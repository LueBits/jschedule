<?php

namespace Untisimport\Untis;

class Importer
{
    private string $encoding;
    function __construct(string $encoding = "CP1252")
    {
        $this->encoding = $encoding;
    }

    function readClasses(string $classFile): array
    {
        $classIt = new \Untisimport\Utils\TsvFileIterator($classFile, $this->encoding);

        foreach ($classIt as $key => $value) {
            $class = new UClass();
            if ($class->readLine($value)) {
                $classes[$class->token] = $class;
            }
        }
        return $classes;
    }

    function readDates(string $dateFile): array
    {
        $dateIt = new \Untisimport\Utils\TsvFileIterator($dateFile, $this->encoding);

        foreach ($dateIt as $key => $value) {
            $date = new UDate();
            if ($date->readLine($value)) {
                $dates[$date->week] = $date;
            }
        }
        return $dates;
    }

    function readRooms(string $roomFile): array
    {
        $roomIt = new \Untisimport\Utils\TsvFileIterator($roomFile, $this->encoding);

        foreach ($roomIt as $key => $value) {
            $room = new URoom();
            if ($room->readLine($value)) {
                $rooms[$room->token] = $room;
            }
        }
        return $rooms;
    }

    function readTeachers(string $teacherFile): array
    {
        $teacherIt = new \Untisimport\Utils\TsvFileIterator($teacherFile, $this->encoding);

        foreach ($teacherIt as $key => $value) {
            $teacher = new UTeacher();
            if ($teacher->readLine($value)) {
                $teachers[$teacher->token] = $teacher;
            }
        }
        return $teachers;
    }

    function readLessons(string $lessonFile): array
    {
        $lessonIt = new \Untisimport\Utils\TsvFileIterator($lessonFile, $this->encoding);

        foreach ($lessonIt as $key => $value) {
            $lesson = new ULesson();
            if ($lesson->readLine($value)) {
                $lessons[] = $lesson;
            }
        }
        return $lessons;
    }
}
