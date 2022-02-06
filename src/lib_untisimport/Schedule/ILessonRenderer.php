<?php
namespace Untisimport\Schedule;

interface ILessonRenderer {
    function renderTeacherView(string $teacher, \DateTime $date) : bool;
    function renderCourseView(string $course, \DateTime $date) : bool;
    function renderRoomView(string $room, \DateTime $date) : bool;
}
?>
