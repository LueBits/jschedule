<?php
namespace Lenne\Untis;

class AssignHelper {
    public static function AssignPrimaryLesson(\Lenne\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) {
        if ($date->date) {
            $target->date = \DateTime::createFromFormat("d.m.Y", $date->date);
            if ($lesson->weekDay>1) {
                $duration = new \DateInterval("P".($lesson->weekDay-1)."D");
                $target->date = $target->date->add( $duration );
            }
        }

        $target->weekDay = $lesson->weekDay;
        $target->hour    = $lesson->classHour;
        $target->course  = $lesson->classToken;
        $target->teacher = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
    }

    public static function AssignReplacementLesson(\Lenne\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) {
        $target->teacherSubstitude = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
        $target->comment = "Vertretung";
    }

    public static function AssignCanceledLesson(\Lenne\Schedule\ReplacementLesson &$target, ULesson $lesson, UDate $date) {
        $target->weekDay = $lesson->weekDay;
        $target->hour    = $lesson->classHour;
        $target->course  = $lesson->classToken;
        $target->teacher = $lesson->teacherToken;
        $target->lesson  = $lesson->subjectToken;
        $target->room    = $lesson->roomToken;
        $target->comment = "Ausfall";
    }
}
?>