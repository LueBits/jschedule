<?php
namespace Lenne\Untis;

require_once 'Untis/UTeacher.php';
require_once 'Untis/UClass.php';
require_once 'Untis/UDate.php';
require_once 'Untis/URoom.php';
require_once 'Untis/ULesson.php';
require_once 'Utils/TsvFileIterator.php';

class Importer {
    function __construct() {
        
    }

    function readClasses(string $classFile) : array {
        $classIt = new \Lenne\Utils\TsvFileIterator($classFile);

        foreach($classIt as $key => $value) {
            $class = new UClass();     
            if ($class->readLine($value)) {
                $classes[$class->token] = $class;
            }
        }
        return $classes;    
    }

    function readDates(string $dateFile) : array {
        $dateIt = new \Lenne\Utils\TsvFileIterator($dateFile);

        foreach($dateIt as $key => $value) {
            $date = new UDate();     
            if ($date->readLine($value)) {
                $dates[$date->week] = $date;
            }
        }
        return $dates;
    }

    function readRooms(string $roomFile) : array {
        $roomIt = new \Lenne\Utils\TsvFileIterator($roomFile);

        foreach($roomIt as $key => $value) {
            $room = new URoom();     
            if ($room->readLine($value)) {
                $rooms[$room->token] = $room;
            }
        }
        return $rooms;
    }

    function readTeachers(string $teacherFile) : array {
        $teacherIt = new \Lenne\Utils\TsvFileIterator($teacherFile);

        foreach($teacherIt as $key => $value) {
            $teacher = new UTeacher();     
            if ($teacher->readLine($value)) {
                $teachers[$teacher->token] = $teacher;
            }
        }
        return $teachers;
    }

    function readLessons(string $lessonFile) : array {
        $lessonIt = new \Lenne\Utils\TsvFileIterator($lessonFile);

        foreach($lessonIt as $key => $value) {
            $lesson = new ULesson();     
            if ($lesson->readLine($value)) {
                $lessons[] = $lesson;
            }
        }
        return $lessons;
    }
}
?>
