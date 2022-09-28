<?php

namespace Untisimport\Untis;

use Untisimport\Schedule\Lesson;
use Untisimport\Schedule\Supervision;

class UntisReader implements \Untisimport\Schedule\ILessonReader, \Untisimport\Schedule\ISupervisionReader
{
    private string $untisDirectory;
    private bool $filterCancelled;
    private string $defaultSub;
    private Importer $importer;

    public bool $status;

    function __construct(string $untisDirectory, string $encoding = "CP1252", array $params = null)
    {
        $this->untisDirectory = $this->getCleansedPath($untisDirectory);
        $this->importer = new Importer($encoding);
        $this->status = file_exists($this->untisDirectory . DIRECTORY_SEPARATOR . 'class.txt');
        $this->filterCancelled = false;
        $this->filterOutdated = true;
        $this->defaultSub = '';
        if ($params != null) {
            if (array_key_exists('filterCancelled', $params)) {
                $this->filterCancelled = $params['filterCancelled'] == '1';
            }
            $this->defaultSub = array_key_exists('default_sub', $params) ? $params['default_sub'] : '';
        }
    }
    public function readSupervisions(): array
    {
        $corridors = $this->importer->readCorridors($this->untisDirectory . DIRECTORY_SEPARATOR . 'corridor.txt');
        $teachers = $this->importer->readTeachers($this->untisDirectory . DIRECTORY_SEPARATOR . 'teacher.txt');
        $superVisions  = $this->importer->readSuperVisions($this->untisDirectory . DIRECTORY_SEPARATOR . 'supervision.txt');

        $result = $this->createSupervisions($superVisions);
        $this->assignTeachers($result, $teachers);
        $this->assignCorridors($result, $corridors);
        return $result;
    }

    public function readLessons(): array
    {
        $classes  = $this->importer->readClasses($this->untisDirectory . DIRECTORY_SEPARATOR . 'class.txt');
        $dates    = $this->importer->readDates($this->untisDirectory . DIRECTORY_SEPARATOR . 'date.txt');
        $subjects = $this->importer->readSubjects($this->untisDirectory . DIRECTORY_SEPARATOR . 'subject.txt');
        $rooms    = $this->importer->readRooms($this->untisDirectory . DIRECTORY_SEPARATOR . 'room.txt');
        $teachers = $this->importer->readTeachers($this->untisDirectory . DIRECTORY_SEPARATOR . 'teacher.txt');
        $lessons  = $this->importer->readLessons($this->untisDirectory . DIRECTORY_SEPARATOR . 'lesson.txt');

        $lessons = $this->filterLessons($dates, $lessons);

        $result = $this->createReplacementLessons($dates, $lessons);
        $this->assignTeachers($result, $teachers);
        $this->assignRooms($result, $rooms);
        $this->assignSubjects($result, $subjects);
        $this->assignClasses($result, $classes);
        return $result;
    }

    private function filterLessons(array &$dates, array &$lessons): array
    {
        $buffer = array();
        $validWeeks = array();
        $result = array();
        foreach ($dates as $date) {
            // invalid
            if ($date->week == 0) {
                continue;
            }
            // already handled
            if (in_array($date->week, $validWeeks)) {
                continue;
            }
            $validWeeks[] = $date->week;
            // need to find lessons without substitution
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }

                $key = $lesson->getClassKey($date->week);
                if (!array_key_exists($key, $buffer)) {
                    $buffer[$key] = array($lesson);
                } else {
                    $buffer[$key][] = $lesson;
                }
            }
        }
        // search for substituded lessons ('x' cancel + '1' sub)
        foreach ($buffer as $key => $group) {
            $x = false;
            $subOnly = true;
            $week = explode('-', $key)[0];
            foreach ($group as $lesson) {
                if ($lesson->getLessonValue($week) == 'x') {
                    $x = true;
                    $subOnly = false;
                    break;
                }
            }
            $takeIt = true;
            if ($this->filterCancelled) {
                $takeIt = $x && count($group) > 1;
            }
            $takeIt &= !$subOnly;
            if ($takeIt) {
                $result = array_merge($result, $group);
            }
        }

        unset($buffer);
        return $result;
    }

    private function getCleansedPath(string $path): string
    {
        $result = str_replace('/', DIRECTORY_SEPARATOR, $path);
        $result = str_replace('\\', DIRECTORY_SEPARATOR, $result);

        if (!empty($result) && substr($result, -1) == DIRECTORY_SEPARATOR) {
            $result = substr($result, 0, -1);
        }
        return $result;
    }

    private function createSupervisions(array &$supervisions): array
    {
        $result = array();
        foreach ($supervisions as &$sv) {
            if ($sv->mode == 0) {
                continue;
            }
            $supervision = new Supervision();
            $supervision->assignSupervision($sv);
            $result[] = $supervision;
        }

        return $result;
    }

    private function createReplacementLessons(array &$dates, array &$lessons): array
    {
        $buffer = array();
        $validWeeks = array();
        $result = array();
        foreach ($dates as $date) {
            if ($date->week == 0) {
                continue;
            }
            if (in_array($date->week, $validWeeks)) {
                continue;
            }
            $validWeeks[] = $date->week;
            // first run in order to create class wise groups
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }

                $key = $lesson->getClassKey($date->week);
                if (!array_key_exists($key, $buffer)) {
                    $buffer[$key] = array($lesson);
                } elseif ($lesson->getLessonValue($date->week) == 'x') {
                    array_unshift($buffer[$key], $lesson);
                } else {
                    $buffer[$key][] = $lesson;
                }
            }
            foreach ($buffer as $key => $group) {
                while (count($group) > 0) {
                    $lesson = array_shift($group);
                    if ($lesson->getLessonValue($date->week) == 'x') {
                        $rplLesson = new Lesson();
                        $rplLesson->assignCanceledLesson($lesson, $date, $this->defaultSub);
                        $result[] = $rplLesson;
                        $subLesson = $this->getBestMatch($group, $lesson);
                        if (!is_null($subLesson)) {
                            $rplLesson->assignReplacementLesson($subLesson, $date);                            
                        }
                    }
                }
            }

            //         if ($lesson->weeks[$date->week] != 'x') {
            //             continue;
            //         }
            //         $replLesson = new Lesson();
            //         $replLesson->assignCanceledLesson($lesson, $date, $this->defaultSub);
            //         $key = $lesson->getClassKey($date->week);

            //         if (array_key_exists($key, $buffer)) {
            //             $values = &$buffer[$key];
            //             $values[] = $replLesson;
            //         } else {
            //             $values = array();
            //             $values[] = $replLesson;
            //             $buffer[$key] = $values;
            //         }
            //     }
            //     // second run to create substituted lessons
            //     $orphaned = array();
            //     foreach ($lessons as $lesson) {
            //         if (!array_key_exists($date->week, $lesson->weeks)) {
            //             continue;
            //         }

            //         if ($lesson->weeks[$date->week] != '1') {
            //             continue;
            //         }
            //         $key = $lesson->getClassKey($date->week);
            //         if (array_key_exists($key, $buffer)) {
            //             $values = &$buffer[$key];
            //             $i = $this->getBestMatchIndex($values, $lesson);
            //             if ($i >= 0) {
            //                 $replLesson = &$values[$i];
            //                 $replLesson->assignReplacementLesson($lesson, $date);
            //             } else {
            //                 $orphaned[] = $lesson;
            //             }
            //         } else {
            //             //     // TODO regular lessons?
            //             //     // echo "not catched!";
            //             //     // var_dump($lesson);
            //         }
            //     }
            //     // process orphaned
            //     foreach ($orphaned as $lesson) {
            //         $key = $lesson->getClassKey($date->week);
            //         if (array_key_exists($key, $buffer)) {
            //             $values = &$buffer[$key];
            //             $i = $this->getFirstMatchIndex($values);
            //             if ($i >= 0) {
            //                 $replLesson = &$values[$i];
            //                 $replLesson->assignReplacementLesson($lesson, $date);
            //             }
            //         } else {
            //             //     // TODO regular lessons?
            //             //     // echo "not catched!";
            //             //     // var_dump($lesson);
            //         }
            //     }
        }
        // $result = array();
        // $this->flattenBuffer($buffer, $result);
        return $result;
    }

    private function flattenBuffer(array &$buffer, array &$result): int
    {
        $count = 0;
        foreach ($buffer as &$values) {
            foreach ($values as &$value) {
                $result[] = $value;
                $count++;
            }
        }
        return $count;
    }

    private function getBestMatch(array &$values, object &$lesson): ?object
    {        
        foreach ($values as $candidate) {
            $rating = 0;
            if ($lesson->subjectToken == $candidate->subjectToken) {
                $rating += 1;
            }
            if ($lesson->roomToken == $candidate->roomToken) {
                $rating += 1;
            }
            if ($lesson->teacherToken == $candidate->teacherToken) {
                $rating += 1;
            }
            $candidate->tag = $rating;
        }
        $rated = $values[0];
        for ($i=1; $i < count($values); $i++) { 
            if (((int)$rated->tag) < ((int)($values[$i]->tag)) )
            {
                $rated = $values[$i];
            }
        }

        return $rated;
    }

    private function assignTeachers(array &$lessons, array &$teachers): void
    {
        foreach ($lessons as &$lesson) {
            if (!is_null($lesson->teacher) && array_key_exists($lesson->teacher->token, $teachers)) {
                $lesson->teacher->assign($teachers[$lesson->teacher->token]);
            }

            if (!is_null($lesson->subTeacher) && array_key_exists($lesson->subTeacher->token, $teachers)) {
                $lesson->subTeacher->assign($teachers[$lesson->subTeacher->token]);
            }
        }
    }

    private function assignCorridors(array &$supervisions, array &$corridors): void
    {
        foreach ($supervisions as &$vision) {
            if (!is_null($vision->corridor) && array_key_exists($vision->corridor->token, $corridors)) {
                $vision->corridor->assign($corridors[$vision->corridor->token]);
            }
        }
    }

    private function assignRooms(array &$lessons, array &$rooms): void
    {
        foreach ($lessons as &$lesson) {
            if (!is_null($lesson->room) && array_key_exists($lesson->room->token, $rooms)) {
                $lesson->room->assign($rooms[$lesson->room->token]);
            }
            if (property_exists($lesson, 'subRoom')) {
                if (!is_null($lesson->subRoom) && array_key_exists($lesson->subRoom->token, $rooms)) {
                    $lesson->subRoom->assign($rooms[$lesson->subRoom->token]);
                }
            }
        }
    }

    private function assignSubjects(array &$lessons, array &$subjects): void
    {
        foreach ($lessons as &$lesson) {
            if (!is_null($lesson->subject) && array_key_exists($lesson->subject->token, $subjects)) {
                $lesson->subject->assign($subjects[$lesson->subject->token]);
            }

            if (!is_null($lesson->subSubject) && array_key_exists($lesson->subSubject->token, $subjects)) {
                $lesson->subSubject->assign($subjects[$lesson->subSubject->token]);
            }
        }
    }

    private function assignClasses(array &$lessons, array &$classes): void
    {
        foreach ($lessons as &$lesson) {
            if (is_null($lesson->course)) {
                continue;
            }
            if (array_key_exists($lesson->course->token, $classes)) {
                $lesson->course->assign($classes[$lesson->course->token]);
            }
        }
    }
}
