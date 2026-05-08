<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Infrastructure\TsvFileIterator;
use Lenne\UntisImport\Untis\Parser\LessonParser;
use Lenne\UntisImport\Untis\Parser\RoomParser;
use Lenne\UntisImport\Untis\Parser\SupervisionParser;
use Lenne\UntisImport\Untis\Parser\TeacherParser;
use Lenne\UntisImport\Untis\Reader\UntisReader;

final class Factory
{
    public static function createFromDirectory(
        string $directory
    ): UntisReader {
        return new UntisReader(
            directory: $directory,
            iterator: new TsvFileIterator(),
            lessonParser: new LessonParser(),
            teacherParser: new TeacherParser(),
            roomParser: new RoomParser(),
            supervisionParser: new SupervisionParser(),
        );
    }
}