<?php
namespace Lenne\Schedule;

require_once "Schedule/ReplacementLesson.php";
require_once "Schedule/ILessonRenderer.php";

class HtmlRenderer implements ILessonRenderer {
    function __construct()
    {
        
    }

    function renderLessons(array $lessons) : bool {
        echo "<table style='width:100%'>\n";
        echo "<tr>\n";
        echo "<th>Wochentag</th>\n";
        echo "<th>Stunde</th>\n";
        echo "<th>Lehrer</th>\n";
        echo "<th>Klasse</th>\n";
        echo "<th>Fach</th>\n";
        echo "<th>Raum</th>\n";
        echo "<th>Bemerkung</th>\n";
        echo "</tr>\n";
        for($i=1;$i<=10; $i++) {
            $row = HtmlRenderer::filterByWeekday($lessons, $i);
            foreach($row as $item) {
                echo "<tr>\n";
                echo "<td>$item->weekDay</td>\n";
                echo "<td>$item->hour</td>\n";
                echo "<td>$item->teacher</td>\n";
                echo "<td>$item->course</td>\n";
                echo "<td>$item->lesson</td>\n";
                echo "<td>$item->room</td>\n";
                echo "<td>$item->comment</td>\n";
                echo "</tr>\n";
            }
        }
        echo "</table>";
        return true;
    }

    static function filterByWeekday(array &$lessons, int $hour) : array {
        $result = array();
        foreach($lessons as $lesson) {
            if ($lesson->hour == $hour)
                $result[] = $lesson;
        }
        return $result;
    }
}
?>