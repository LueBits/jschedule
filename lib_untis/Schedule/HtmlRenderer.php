<?php
namespace Untis\Schedule;

require_once "Schedule/ReplacementLesson.php";
require_once "Schedule/ILessonRenderer.php";

class HtmlRenderer implements ILessonRenderer {
    private array $lessons;

    function __construct(array $lessons)    
    {
        $this->lessons = $lessons;
    }

    function renderTeacherView(string $teacher, \DateTime $date) : bool {
        $teacherLessons = $this->filterLessons($this->lessons, 'filterByTeacher', $teacher);
        $teacherLessons = $this->filterLessons($teacherLessons, 'filterByDate', $date);
        return $this->renderLessons($teacherLessons, $date->format("d.m.Y")." ".$teacher);
    }
    function renderCourseView(string $course, \DateTime $date) : bool {  
        $courseLessons = $this->filterLessons($this->lessons, 'filterByCourse', $course);
        $courseLessons = $this->filterLessons($courseLessons, 'filterByDate', $date);
        return $this->renderLessons($courseLessons, $date->format("d.m.Y")." ".$course);
    }

    function renderRoomView(string $room, \DateTime $date) : bool {
        return false;
    }

    function filterLessons(array &$lessons, string $filerMethod, $filter) : array {
        $result = array();
        foreach($lessons as $item) {
            if (call_user_func_array(array($this, $filerMethod), array($item, $filter))) {
                $result[] = $item;
            }
        }
        return $result;
    }

    function filterByTeacher(ReplacementLesson $lesson, string $teacher) : bool {
        return $lesson->teacherSubstitude == $teacher;
    }

    function filterByCourse(ReplacementLesson $lesson, string $course) : bool {
        return $lesson->course == $course;
    }

    function filterByRoom(ReplacementLesson $lesson, string $room) : bool {
        return $lesson->room == $room;
    }

    function filterByDate(ReplacementLesson $lesson, \DateTime $date) : bool {
        return $lesson->date->format("Y-m-d") == $date->format("Y-m-d");
    }

    function renderLessons(array &$lessons, string $header) : bool {
        echo "<h2>".htmlentities($header)."</h2>";
        echo "<table style='width:100%'>\n";
        echo "<tr>\n";
        echo "<th>Wochentag</th>\n";
        echo "<th>Stunde</th>\n";
        echo "<th>Lehrer</th>\n";
        echo "<th>Klasse</th>\n";
        echo "<th>Fach</th>\n";
        echo "<th>Raum</th>\n";
        echo "<th>Vertretung</th>\n";
        echo "<th>Bemerkung</th>\n";
        echo "</tr>\n";
        for($i=1;$i<=10; $i++) {
            $row = $this->filterByHour($lessons, $i);
            foreach($row as $item) {
                echo "<tr>\n";
                echo "<td>$item->weekDay</td>\n";
                echo "<td>$item->hour</td>\n";
                echo "<td>$item->teacher</td>\n";
                echo "<td>$item->course</td>\n";
                echo "<td>$item->lesson</td>\n";
                echo "<td>$item->room</td>\n";
                echo "<td>$item->teacherSubstitude</td>\n";
                echo "<td>$item->comment</td>\n";
                echo "</tr>\n";
            }
        }
        echo "</table>";
        return true;
    }    

    function filterByHour(array &$lessons, int $hour) : array {
        $result = array();
        foreach($lessons as $lesson) {
            if ($lesson->hour == $hour)
                $result[] = $lesson;
        }
        return $result;
    }
}
?>