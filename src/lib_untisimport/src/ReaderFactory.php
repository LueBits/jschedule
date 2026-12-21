<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\Parser\SchoolClassParser;
use Lenne\UntisImport\Untis\Parser\CorridorParser;
use Lenne\UntisImport\Untis\Parser\LessonParser;
use Lenne\UntisImport\Untis\Parser\RoomParser;
use Lenne\UntisImport\Untis\Parser\SubjectParser;
use Lenne\UntisImport\Untis\Parser\SupervisionParser;
use Lenne\UntisImport\Untis\Parser\TeacherParser;
use Lenne\UntisImport\Untis\Parser\WeekDefinitionParser;
use Lenne\UntisImport\Untis\Parser\TimeSlotParser;
use Lenne\UntisImport\Untis\Parser\TwoColumnParser;
use Lenne\UntisImport\Untis\Reader\UntisReader;

final class ReaderFactory
{
    public static function createFromDirectory(
        string $directory,
        string $encoding
    ): UntisReader {
        if (!is_dir($directory)) {
            throw new \InvalidArgumentException("'$directory' is not a valid directory.");
        }

        $twoColumnParser = new TwoColumnParser();
        return new UntisReader(
            directory: $directory,
            encoding: $encoding,
            classParser: new SchoolClassParser($twoColumnParser),
            corridorParser: new CorridorParser($twoColumnParser),
            lessonParser: new LessonParser(),
            teacherParser: new TeacherParser(),
            roomParser: new RoomParser($twoColumnParser),
            supervisionParser: new SupervisionParser(),
            subjectParser: new SubjectParser($twoColumnParser),
            dateParser: new WeekDefinitionParser(),
            timeParser: new TimeSlotParser(),
        );
    }
}
