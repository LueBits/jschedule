<?php

namespace Untisimport\Untis;

use Untisimport\Schedule\Lesson;


class LessonReader implements \Untisimport\Schedule\ILessonReader
{
    private string $untisDirectory;
    private Importer $importer;

    function __construct(string $untisDirectory, string $encoding = "CP1252")
    {
        $this->untisDirectory = $this->getClensedPath($untisDirectory);
        $this->importer = new Importer($encoding);
    }

    private function getClensedPath(string $path): string
    {
        $result = str_replace('/', DIRECTORY_SEPARATOR, $path);
        $result = str_replace('\\', DIRECTORY_SEPARATOR, $result);

        if (!empty($result) && substr($result, -1) == DIRECTORY_SEPARATOR) {
            $result = substr($result, 0, -1);
        }
        return $result;
    }

    public function readLessons(): array
    {
        $classes  = $this->importer->readClasses($this->untisDirectory . DIRECTORY_SEPARATOR . 'class.txt');
        $dates    = $this->importer->readDates($this->untisDirectory . DIRECTORY_SEPARATOR . 'date.txt');
        $rooms    = $this->importer->readRooms($this->untisDirectory . DIRECTORY_SEPARATOR . 'room.txt');
        $teachers = $this->importer->readTeachers($this->untisDirectory . DIRECTORY_SEPARATOR . 'teacher.txt');
        $lessons  = $this->importer->readLessons($this->untisDirectory . DIRECTORY_SEPARATOR . 'lesson.txt');

        $result = $this->createReplacementLessons($dates, $lessons);
        $this->assignTeachers($result, $teachers);
        $this->assignRooms($result, $rooms);
        $this->assignClasses($result, $classes);
        return $result;
        //return $this->cleanLessons($result);
    }

    /**
     * It looks like, that _all_ lessons have been exported. So lets lremove the regular.
     */
    private function cleanLessons(array &$lessons): array
    {
        $result = array();
        foreach ($lessons as $key => $lesson) {
            if (isset($lesson->substitute->token) && !empty($lesson->substitute->token)) {
                $result[$key] = $lesson;
            } else {
                echo "going to remove:";
                var_dump($lesson);
            }
        }
        // code smell!
        // clearing passed in variable!
        unset($lessons);
        return $result;
    }

    // private function createReplacementLessons(array &$dates, array &$lessons): array
    // {
    //     $result = array();
    //     $validWeeks = array();
    //     foreach ($dates as $date) {
    //         if ($date->week == 0) {
    //             continue;
    //         }
    //         if (in_array($date->week, $validWeeks)) {
    //             continue;
    //         }
    //         $validWeeks[] = $date->week;

    //         foreach ($lessons as $lesson) {
    //             if (!array_key_exists($date->week, $lesson->weeks)) {
    //                 continue;
    //             }

    //             if (array_key_exists($lesson->getKey($date->week), $result)) {
    //                 $replLesson = $result[$lesson->getKey($date->week)];
    //                 $replLesson->assignReplacementLesson($lesson, $date);
    //             } else {
    //                 $replLesson = new Lesson();
    //                 $result[$lesson->getKey($date->week)] = $replLesson;
    //                 $replLesson->assignPrimaryLesson($lesson, $date);
    //             }
    //             if ($lesson->weeks[$date->week] == 'x') {
    //                 $replLesson->assignCanceledLesson($lesson, $date);
    //             }
    //         }
    //     }

    //     return $result;
    // }

    private function createReplacementLessons(array &$dates, array &$lessons): array
    {
        $result = array();
        $validWeeks = array();
        foreach ($dates as $date) {
            if ($date->week == 0) {
                continue;
            }
            if (in_array($date->week, $validWeeks)) {
                continue;
            }
            $validWeeks[] = $date->week;
            // first run to create cancelled hours
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }
                if ($lesson->weeks[$date->week] != 'x') {
                    continue;
                }
                $replLesson = new Lesson();
                $replLesson->assignPrimaryLesson($lesson, $date);
                $replLesson->assignCanceledLesson($lesson, $date);
                $result[$lesson->getKey($date->week)] = $replLesson;
            }
            // second run to create substituted hours
            foreach ($lessons as $lesson) {
                if (!array_key_exists($date->week, $lesson->weeks)) {
                    continue;
                }

                if ($lesson->weeks[$date->week] == 'x' || $lesson->weeks[$date->week] == '0') {
                    continue;
                }
                if (array_key_exists($lesson->getKey($date->week), $result)) {
                    $replLesson = &$result[$lesson->getKey($date->week)];
                    $replLesson->assignReplacementLesson($lesson, $date);
                    echo "catched!";
                    var_dump($lesson);
                    var_dump($replLesson);
                } else {
                    // TODO regular lessons?
                    // echo "not catched!";
                    // var_dump($lesson);
                }
            }
        }
        return $result;
    }

    private function assignTeachers(array &$lessons, array $teachers): void
    {
        foreach ($lessons as $lesson) {
            if (!is_null($lesson->teacher) && array_key_exists($lesson->teacher->token, $teachers)) {
                $lesson->teacher->assign($teachers[$lesson->teacher->token]);
            }

            if (!is_null($lesson->substitute) && array_key_exists($lesson->substitute->token, $teachers)) {
                $lesson->substitute->assign($teachers[$lesson->substitute->token]);
            }
        }
    }

    private function assignRooms(array &$lessons, array $rooms): void
    {
        foreach ($lessons as $lesson) {
            if (is_null($lesson->room)) {
                continue;
            }
            if (array_key_exists($lesson->room->token, $rooms)) {
                $lesson->room->assign($rooms[$lesson->room->token]);
            }
        }
    }

    private function assignClasses(array &$lessons, array $classes): void
    {
        foreach ($lessons as $lesson) {
            if (is_null($lesson->course)) {
                continue;
            }
            if (array_key_exists($lesson->course->token, $classes)) {
                $lesson->course->assign($classes[$lesson->course->token]);
            }
        }
    }
}
