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
        $classes = array();
        foreach ($classIt as $value) {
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
        $dates = array();
        foreach ($dateIt as $value) {
            $date = new UDate();
            if ($date->readLine($value)) {
                $dates[$date->week] = $date;
            }
        }
        return $dates;
    }

    function readSubjects(string $subjectFile): array
    {
        $subjectIt = new \Untisimport\Utils\TsvFileIterator($subjectFile, $this->encoding);
        $subjects = array();
        foreach ($subjectIt as $value) {
            $subject = new USubject();
            if ($subject->readLine($value)) {
                $subjects[$subject->token] = $subject;
            }
        }
        return $subjects;
    }

    function readCorridors(string $corridorFile): array
    {
        $it = new \Untisimport\Utils\TsvFileIterator($corridorFile, $this->encoding);
        $result = array();
        foreach ($it as $value) {
            $corridor = new UCorridor();
            if ($corridor->readLine($value)) {
                $result[$corridor->token] = $corridor;
            }
        }
        return $result;
    }

    function readRooms(string $roomFile): array
    {
        $roomIt = new \Untisimport\Utils\TsvFileIterator($roomFile, $this->encoding);
        $rooms = array();
        foreach ($roomIt as $value) {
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
        $teachers = array();
        foreach ($teacherIt as $value) {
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
        $lessons = array();
        foreach ($lessonIt as $value) {
            $lesson = new ULesson();
            if ($lesson->readLine($value)) {
                $lessons[] = $lesson;
            }
        }
        return $lessons;
    }

    function readSupervisions(string $fileName): array
    {
        $it = new \Untisimport\Utils\TsvFileIterator($fileName, $this->encoding);
        $result = array();
        foreach ($it as $value) {
            $sv = new USupervision();
            if ($sv->readLine($value)) {
                $result[] = $sv;
            }
        }
        return $result;
    }
}
