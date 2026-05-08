<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\Dto\LessonEntry;
use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\ValueObject\WeekPattern;

final class LessonParser
{
    public function parseLine(string $line): LessonEntry
    {
        $line = trim($line);

        if ($line === '') {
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

        return new LessonEntry(
            teacherShortName: trim($columns[0]),
            weekday: WeekDay::from((int) $columns[1]),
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
