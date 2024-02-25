<?php
namespace Lenne\Untis\Import;

use Lenne\Untis\Import\Untis\UntisReader;

class Factory
{
    public static function getLessonReader(
            string $untisFolder,
            string $encoding,
            array $params = null ) : Schedule\ILessonReader
    {
        return new UntisReader($untisFolder, $encoding, $params);
    }

    public static function getSupervisionReader(string $untisFolder, string $encoding): Schedule\ISupervisionReader
    {
        return new UntisReader($untisFolder, $encoding);
    }
}
