<?php
namespace Untisimport;

class Factory
{
    public static function getLessonReader(string $untisFolder, string $encoding, array $params = null ) : Schedule\ILessonReader
    {
        return new Untis\UntisReader($untisFolder, $encoding, $params);
    }

    public static function getSupervisionReader(string $untisFolder, string $encoding): Schedule\ISupervisionReader
    {
        return new Untis\UntisReader($untisFolder, $encoding);
    }
}