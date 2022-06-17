<?php
namespace Untisimport;

class Factory
{
    public static function getLessonReader(string $untisFolder, string $encoding) : Schedule\ILessonReader
    {
        return new Untis\UntisReader($untisFolder, $encoding);
    }

    public static function getSupervisionReader(string $untisFolder, string $encoding): Schedule\ISupervisionReader
    {
        return new Untis\UntisReader($untisFolder, $encoding);
    }
}