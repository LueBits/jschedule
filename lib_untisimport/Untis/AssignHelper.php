<?php
namespace Untisimport\Untis;

class AssignHelper 
{
    public static function AssignPrimaryLesson(\Untisimport\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) 
    {
        AssignHelper::SetDate($target, $date, $lesson->weekDay-1);
        $target->weekDay = $lesson->weekDay;
        $target->hour    = $lesson->classHour;
        $target->course  = $lesson->classToken;
        $target->teacher = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
    }

    public static function AssignReplacementLesson(\Untisimport\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) 
    {
        AssignHelper::SetDate($target, $date, $lesson->weekDay-1);
        $target->teacherSubstitude = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
        $target->comment = "Vertretung";
    }

    public static function AssignCanceledLesson(\Untisimport\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) 
    {
        AssignHelper::SetDate($target, $date, $lesson->weekDay-1);
        $target->weekDay = $lesson->weekDay;
        $target->hour    = $lesson->classHour;
        $target->course  = $lesson->classToken;
        $target->teacher = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
        $target->comment = "Ausfall";
    }

    private static function SetDate(\Untisimport\Schedule\ReplacementLesson &$target, UDate $date, int $offset) 
    { 
        if ($date->date) {
            $lessonDate = \DateTime::createFromFormat("Ymd", $date->date);
            if ($lessonDate)
                {$target->date = $lessonDate;}
            else
                {echo "Unknown date format!";}
            
            if ($offset > 0) {
                $duration = new \DateInterval("P".$offset."D");
                $target->date = $target->date->add( $duration );
            }
        }
        else {
            echo "Unknown date!";
        }

    }
}
?>