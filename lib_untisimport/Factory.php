<?php
namespace Untisimport;

class Factory
{
    public static function getLessonReader(string $untisFolder) : Schedule\ILessonReader
    {
        return new Untis\LessonReader($untisFolder);
    }
}