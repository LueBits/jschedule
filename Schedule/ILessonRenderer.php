<?php
namespace Lenne\Schedule;

interface ILessonRenderer {
    function renderLessons(array $lessons) : bool;
}
?>
