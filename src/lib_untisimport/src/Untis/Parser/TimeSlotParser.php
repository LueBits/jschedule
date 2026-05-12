<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;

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
            weekDay: WeekDay::from((int) $columns[0]),
            periodNumber: (int) $columns[1],
            lessonCount: (int) $columns[2],
            startTime: $start,
            endTime: $end
        );
    }
}
