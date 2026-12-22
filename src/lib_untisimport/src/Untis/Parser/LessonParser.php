<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Parser;

use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\ValueObject\WeekPattern;

final class LessonParser
{
    public function parseLine(string $line): Lesson
    {
        if (trim($line) === '') {
            throw new \InvalidArgumentException(
                'Lesson line must not be empty.'
            );
        }

        $columns = explode("\t", $line);

        if ($columns === false || count($columns) < 9) {
            throw new \InvalidArgumentException(
                'Invalid lesson line: expected at least 9 columns.'
            );
        }

        return new Lesson(
            teacherShortName: trim($columns[0]),
            weekday: Weekday::from((int) $columns[1]),
            period: (int) $columns[2],
            subjectShortName: trim($columns[3]),
            roomShortName: trim($columns[4]),
            untisLessonId: (int) $columns[5],
            classShortName: trim($columns[7]),
            weekPattern: new WeekPattern(trim($columns[8])),
            couplingId: isset($columns[9])
                ? (int) trim($columns[9])
                : 0,
        );
    }
}
