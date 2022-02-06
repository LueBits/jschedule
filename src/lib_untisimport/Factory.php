<?php
namespace Untisimport;

class Factory
{
    public static function getLessonReader(string $untisFolder, string $encoding) : Schedule\ILessonReader
    {
        return new Untis\LessonReader($untisFolder, $encoding);
    }
}