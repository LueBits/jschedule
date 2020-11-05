<?php
namespace Lenne\Schedule;

class ReplacementLesson {
    public string $date="";
    public int $weekDay=0; 
    public int $hour=0; 
    public string $teacher="";
    public string $course="";
    public string $teacherSubstitude="";
    public string $lesson="";
    public string $room="";
    public string $comment="";

    function __construct()
    {
        
    }
}
?>