<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport;

use LueBits\UntisImport\Untis\Parser\SchoolClassParser;
use LueBits\UntisImport\Untis\Parser\CorridorParser;
use LueBits\UntisImport\Untis\Parser\LessonParser;
use LueBits\UntisImport\Untis\Parser\RoomParser;
use LueBits\UntisImport\Untis\Parser\SubjectParser;
use LueBits\UntisImport\Untis\Parser\SupervisionParser;
use LueBits\UntisImport\Untis\Parser\TeacherParser;
use LueBits\UntisImport\Untis\Parser\WeekDefinitionParser;
use LueBits\UntisImport\Untis\Parser\TimeSlotParser;
use LueBits\UntisImport\Untis\Parser\TwoColumnParser;
use LueBits\UntisImport\Untis\Reader\UntisReader;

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
