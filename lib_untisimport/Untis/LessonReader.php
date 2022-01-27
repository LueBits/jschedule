<?php

namespace Untisimport\Untis;

use Untisimport\Schedule\ReplacementLesson;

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

        return $this->createReplacementLessons($dates, $lessons, $teachers, $classes, $rooms);
    }

    private function createReplacementLessons(&$dates, &$lessons, &$teachers, &$classes, &$rooms): array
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

            foreach ($lessons as $lesson) {
                if (array_key_exists($date->week, $lesson->weeks)) {
                    if (array_key_exists($lesson->getKey($date->week), $result)) {
                        $replLesson = $result[$lesson->getKey($date->week)];
                        AssignHelper::AssignReplacementLesson($replLesson, $lesson, $date);
                    } else {
                        $replLesson = new ReplacementLesson();
                        $result[$lesson->getKey($date->week)] = $replLesson;
                        AssignHelper::AssignPrimaryLesson($replLesson, $lesson, $date);
                    }
                    if ($lesson->weeks[$date->week] == 'x') {
                        AssignHelper::AssignCanceledLesson($replLesson, $lesson, $date);
                    }
                }
            }
        }

        foreach ($result as $lesson) {
            if (!array_key_exists($lesson->teacher, $teachers)) {
                continue;
            }
            var_dump($teachers[$lesson->teacher]);
        }
        return $result;
    }
}
