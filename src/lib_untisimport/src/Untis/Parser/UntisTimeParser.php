<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\DTO\UntisTimeEntry;
use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;

final class UntisTimeParser
{
    public function parseLine(string $line): UntisTimeEntry
    {
        $line = trim($line);

        if ($line === '') {
            throw new \InvalidArgumentException(
                'Time line must not be empty.'
            );
        }

        $columns = explode("\t", $line);

        if (count($columns) < 5) {
            throw new \InvalidArgumentException(
                'Invalid time line: expected 5 columns.'
            );
        }

        $start = UntisTime::fromString(trim($columns[3]));
        $end = UntisTime::fromString(trim($columns[4]));

        return new UntisTimeEntry(
            weekDay: WeekDay::from((int) $columns[0]),
            lessonCount: (int) $columns[1],
            periodNumber: (int) $columns[2],
            startTime: $start,
            endTime: $end
        );
    }
}
