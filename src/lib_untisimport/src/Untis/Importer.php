<?php

namespace Lenne\Untis\Import\Untis;

use Lenne\Untis\Import\Untis\UDate;
use Lenne\Untis\Import\Untis\URoom;
use Lenne\Untis\Import\Untis\UClass;
use Lenne\Untis\Import\Untis\ULesson;
use Lenne\Untis\Import\Untis\USubject;
use Lenne\Untis\Import\Untis\UTeacher;
use Lenne\Untis\Import\Untis\UCorridor;
use Lenne\Untis\Import\Untis\USupervision;
use Lenne\Untis\Import\Utils\TsvFileIterator;

class Importer
{
    private string $encoding;
    public function __construct(string $encoding = "CP1252")
    {
        $this->encoding = $encoding;
    }

    public function readClasses(string $classFile): array
    {
        $classIt = new TsvFileIterator($classFile, $this->encoding);
        $classes = array();
        foreach ($classIt as $value) {
            $class = new UClass();
            if ($class->readLine($value)) {
                $classes[$class->token] = $class;
            }
        }
        return $classes;
    }

    public function readDates(string $dateFile): array
    {
        $dateIt = new TsvFileIterator($dateFile, $this->encoding);
        $dates = array();
        foreach ($dateIt as $value) {
            $date = new UDate();
            if ($date->readLine($value)) {
                $dates[$date->week] = $date;
            }
        }
        return $dates;
    }

    public function readSubjects(string $subjectFile): array
    {
        $subjectIt = new TsvFileIterator($subjectFile, $this->encoding);
        $subjects = array();
        foreach ($subjectIt as $value) {
            $subject = new USubject();
            if ($subject->readLine($value)) {
                $subjects[$subject->token] = $subject;
            }
        }
        return $subjects;
    }

    public function readCorridors(string $corridorFile): array
    {
        $it = new TsvFileIterator($corridorFile, $this->encoding);
        $result = array();
        foreach ($it as $value) {
            $corridor = new UCorridor();
            if ($corridor->readLine($value)) {
                $result[$corridor->token] = $corridor;
            }
        }
        return $result;
    }

    public function readRooms(string $roomFile): array
    {
        $roomIt = new TsvFileIterator($roomFile, $this->encoding);
        $rooms = array();
        foreach ($roomIt as $value) {
            $room = new URoom();
            if ($room->readLine($value)) {
                $rooms[$room->token] = $room;
            }
        }
        return $rooms;
    }

    public function readTeachers(string $teacherFile): array
    {
        $teacherIt = new TsvFileIterator($teacherFile, $this->encoding);
        $teachers = array();
        foreach ($teacherIt as $value) {
            $teacher = new UTeacher();
            if ($teacher->readLine($value)) {
                $teachers[$teacher->token] = $teacher;
            }
        }
        return $teachers;
    }

    public function readLessons(string $lessonFile): array
    {
        $lessonIt = new TsvFileIterator($lessonFile, $this->encoding);
        $lessons = array();
        foreach ($lessonIt as $value) {
            $lesson = new ULesson();
            if ($lesson->readLine($value)) {
                $lessons[] = $lesson;
            }
        }
        return $lessons;
    }

    public function readSupervisions(string $fileName): array
    {
        $it = new TsvFileIterator($fileName, $this->encoding);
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
