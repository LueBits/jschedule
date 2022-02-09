<?php

namespace Untisimport\Schedule;

use \Untisimport\Untis\UClass;
use \Untisimport\Untis\UDate;
use \Untisimport\Untis\ULesson;
use \Untisimport\Untis\URoom;
use \Untisimport\Untis\UTeacher;

class Lesson
{
    public \DateTime $date;
    public int $weekDay = 0;
    public int $hour = 0;
    public UTeacher $teacher;
    public UClass $course;
    public UTeacher $substitute;
    public ULesson $lesson;
    public URoom $room;
    public string $comment = "";

    function __construct()
    {
        $this->date         = new \DateTime();
        $this->teacher      = new UTeacher();
        $this->course       = new UClass();
        $this->substitute   = new UTeacher();
        $this->lesson       = new ULesson();
        $this->room         = new URoom();
    }

    public function assignPrimaryLesson(ULesson &$lesson, UDate &$date)
    {
        $this->setDate($date, $lesson->weekDay - 1);
        $this->weekDay = $lesson->weekDay;
        $this->hour    = $lesson->classHour;
        $this->course  = new UClass($lesson->classToken);
        $this->teacher = new UTeacher($lesson->teacherToken);
        $this->lesson  = new ULesson($lesson->subjectToken);
        $this->room    = new URoom($lesson->roomToken);
    }

    public function assignReplacementLesson(ULesson &$lesson, UDate &$date)
    {
        $this->setDate($date, $lesson->weekDay - 1);
        $this->substitute   = new UTeacher($lesson->teacherToken);
        $this->lesson       = new ULesson($lesson->subjectToken);
        $this->room         = new URoom($lesson->roomToken);
        $this->comment      = "Vertretung";
    }

    public function assignCanceledLesson(ULesson &$lesson, UDate &$date)
    {
        $this->setDate($date, $lesson->weekDay - 1);
        $this->weekDay = $lesson->weekDay;
        $this->hour    = $lesson->classHour;
        $this->course  = new UClass($lesson->classToken);
        $this->teacher = new UTeacher($lesson->teacherToken);
        $this->lesson  = new ULesson($lesson->subjectToken);
        $this->room    = new URoom($lesson->roomToken);
        $this->comment = "Ausfall";
    }

    private function setDate(UDate &$date, int $offset)
    {
        if ($date->date) {
            $lessonDate = \DateTime::createFromFormat("Ymd", $date->date);
            if ($lessonDate) {
                $this->date = $lessonDate->setTime(0, 0, 0, 0);
            } else {
                //TODO error handling
                echo "Unknown date format!";
            }

            if ($offset > 0) {
                $duration = new \DateInterval("P" . $offset . "D");
                $this->date = $this->date->add($duration);
            }
        } else {
            // TODO error handling
            echo "Unknown date!";
        }
    }
}
