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
        $this->defaultSub = '';
        if ($params != null) {
            $this->filterCancelled = array_key_exists('filter', $params) && $params['filter'] == 'cancelled';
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

        if ($this->filterCancelled) {
            $lessons = $this->filterPureCancelledLessons($dates, $lessons);
        }

        $result = $this->filterPureCancelledLessons($dates, $lessons);
        $this->assignTeachers($result, $teachers);
        $this->assignRooms($result, $rooms);
        $this->assignSubjects($result, $subjects);
        $this->assignClasses($result, $classes);
        return $result;
    }

    private function filterPureCancelledLessons(array &$dates, array &$lessons): array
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
            // need to find lessons without substitution
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }

                if ($lesson->weeks[$date->week] != 'x') {
                    continue;
                }
                $key = $lesson->getClassKey($date->week);
                if (!array_key_exists($key, $buffer)) {
                    $buffer[$key] = $lesson->weeks[$date->week];
                }
            }
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }
                if ($lesson->weeks[$date->week] == 'x') {
                    continue;
                }
                if ($lesson->isValid()) {
                    continue;
                }
                $key = $lesson->getClassKey($date->week);
                if (array_key_exists($key, $buffer)) {
                    unset($buffer[$key]);
                }
            }
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }
                if (!$lesson->isValid()) {
                    continue;
                }
                $key = $lesson->getClassKey($date->week);
                if (array_key_exists($key, $buffer)) {
                    $result[] = $lesson;
                }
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
        foreach ($dates as $date) {
            if ($date->week == 0) {
                continue;
            }
            if (in_array($date->week, $validWeeks)) {
                continue;
            }
            $validWeeks[] = $date->week;
            // first run to create cancelled lessons
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }
                if ($lesson->weeks[$date->week] != 'x') {
                    continue;
                }
                $replLesson = new Lesson();
                $replLesson->assignCanceledLesson($lesson, $date, $this->defaultSub);
                $key = $lesson->getClassKey($date->week);

                if (array_key_exists($key, $buffer)) {
                    $values = &$buffer[$key];
                    $values[] = $replLesson;
                } else {
                    $values = array();
                    $values[] = $replLesson;
                    $buffer[$key] = $values;
                }
            }
            // second run to create substituted lessons
            $orphaned = array();
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }

                if ($lesson->weeks[$date->week] != '1') {
                    continue;
                }
                $key = $lesson->getClassKey($date->week);
                if (array_key_exists($key, $buffer)) {
                    $values = &$buffer[$key];
                    $i = $this->getBestMatchIndex($values, $lesson);
                    if ($i >= 0) {
                        $replLesson = &$values[$i];
                        $replLesson->assignReplacementLesson($lesson, $date);
                    } else {
                        $orphaned[] = $lesson;
                    }
                } else {
                    //     // TODO regular lessons?
                    //     // echo "not catched!";
                    //     // var_dump($lesson);
                }
            }
            // process orphaned
            foreach ($orphaned as $lesson) {
                $key = $lesson->getClassKey($date->week);
                if (array_key_exists($key, $buffer)) {
                    $values = &$buffer[$key];
                    $i = $this->getFirstMatchIndex($values);
                    if ($i >= 0) {
                        $replLesson = &$values[$i];
                        $replLesson->assignReplacementLesson($lesson, $date);
                    }
                } else {
                    //     // TODO regular lessons?
                    //     // echo "not catched!";
                    //     // var_dump($lesson);
                }
            }
        }

        $result = array();
        $this->flattenBuffer($buffer, $result);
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

    private function getBestMatchIndex(array &$values, object &$lesson): int
    {
        $result = -1;
        for ($i = 0; $i < count($values); $i++) {
            $value = &$values[$i];
            if ($value->tag == 'done') {
                continue;
            }
            if ($value->subject->token == $lesson->subjectToken && $value->room->token == $lesson->roomToken) {
                $result = $i;
                $value->tag = 'done';
                break;
            }
        }
        if ($result >= 0) {
            return $result;
        }
        for ($i = 0; $i < count($values); $i++) {
            $value = &$values[$i];
            if ($value->tag == 'done') {
                continue;
            }
            if ($value->room->token == $lesson->roomToken) {
                $result = $i;
                $value->tag = 'done';
                break;
            }
        }
        if ($result >= 0) {
            return $result;
        }
        for ($i = 0; $i < count($values); $i++) {
            $value = &$values[$i];
            if ($value->tag == 'done') {
                continue;
            }
            if ($value->subject->token == $lesson->subjectToken) {
                $result = $i;
                $value->tag = 'done';
                break;
            }
        }
        return $result;
    }

    private function getFirstMatchIndex(array &$values): int
    {
        $result = -1;
        for ($i = 0; $i < count($values); $i++) {
            $value = &$values[$i];
            if ($value->tag == 'done') {
                continue;
            }
            $result = $i;
            $value->tag = 'done';
            break;
        }
        return $result;
    }

    // private function dump_for_class(array &$lessons, string $class): void
    // {
    //     foreach ($lessons as &$lesson) {
    //         if ($lesson->course->token === $class) {
    //             var_dump($lesson);
    //         }
    //     }
    // }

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
