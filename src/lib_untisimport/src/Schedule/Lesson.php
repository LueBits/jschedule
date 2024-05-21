<?php

namespace Lenne\Untis\Import\Schedule;

use Lenne\Untis\Import\Untis\UClass;
use Lenne\Untis\Import\Untis\UDate;
use Lenne\Untis\Import\Untis\ULesson;
use Lenne\Untis\Import\Untis\URoom;
use Lenne\Untis\Import\Untis\USubject;
use Lenne\Untis\Import\Untis\UTeacher;
use Lenne\Untis\Import\Untis\WeekDay;
use ValueError;

class Lesson
{
    public \DateTime $date;
    public WeekDay $weekDay = WeekDay::Unknown;
    public int $hour = 0;
    public UClass $course;
    public UTeacher $teacher;
    public UTeacher $subTeacher;
    public USubject $subject;
    public USubject $subSubject;
    public URoom $room;
    public URoom $subRoom;
    public string $comment;
    public string $tag;

    public function __construct()
    {
        $this->date      = new \DateTime();
        $this->teacher   = new UTeacher();
        $this->course    = new UClass();
        $this->subTeacher = new UTeacher();
        $this->subject   = new USubject();
        $this->room      = new URoom();
        $this->subRoom   = new URoom();
        $this->subSubject = new USubject();
        $this->comment   = '';
        $this->tag       = '';
    }

    public function assignCanceledLesson(ULesson &$lesson, UDate &$date, string $comment = '')
    {
        $this->setDate($date, $lesson->weekDay->value - 1);
        $this->weekDay = $lesson->weekDay;
        $this->hour    = $lesson->classHour;
        $this->course  = new UClass($lesson->classToken);
        $this->teacher = new UTeacher($lesson->teacherToken);
        $this->subject = new USubject($lesson->subjectToken);
        $this->room    = new URoom($lesson->roomToken);
        $this->comment = $comment;
    }

    public function assignReplacementLesson(ULesson &$lesson, UDate &$date, string $comment = '')
    {
        $this->setDate($date, $lesson->weekDay->value - 1);
        $this->weekDay      = $lesson->weekDay;
        $this->hour         = $lesson->classHour;
        $this->subTeacher   = new UTeacher($lesson->teacherToken);
        $this->subSubject   = new USubject($lesson->subjectToken);
        $this->subRoom      = new URoom($lesson->roomToken);
        $this->comment      = $comment;
    }

    private function setDate(UDate &$date, int $offset)
    {
        if ($date->date) {
            $lessonDate = \DateTime::createFromFormat('Ymd', $date->date);
            if ($lessonDate) {
                $this->date = $lessonDate->setTime(0, 0, 0, 0);
            } else {
                throw new ValueError("Unknown date format!");
            }

            if ($offset > 0) {
                $duration = new \DateInterval("P" . $offset . 'D');
                $this->date = $this->date->add($duration);
            }
        } else {
            throw new ValueError("Unknown date!");
        }
    }

    public function hash(): string
    {
        $date = $this->date->format('Y-m-d');
        $hour = $this->hour;
        $teacher = $this->teacher->token;
        $course = $this->course->token;
        return hash('md5', "$date-$hour-$teacher-$course");
    }
}
