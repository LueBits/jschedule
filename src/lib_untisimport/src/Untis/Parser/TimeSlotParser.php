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

use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\ValueObject\UntisTime;

final class TimeSlotParser
{
    public function parseLine(string $line): TimeSlot
    {
        if (trim($line) === '') {
            throw new \InvalidArgumentException(
                'Time line must not be empty.'
            );
        }

        $columns = explode("\t", $line);

        if (count($columns) < 4) {
            throw new \InvalidArgumentException(
                'Invalid time line: expected 5 columns.'
            );
        }

        $start = UntisTime::fromString(trim($columns[3]));
        $end = UntisTime::fromString(trim($columns[4]));

        return new TimeSlot(
            weekday: Weekday::from((int) $columns[0]),
            periodNumber: (int) $columns[1],
            lessonCount: (int) $columns[2],
            startTime: $start,
            endTime: $end
        );
    }
}
