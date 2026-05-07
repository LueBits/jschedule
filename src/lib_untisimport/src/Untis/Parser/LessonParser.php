<?php

declare(strict_types=1);

namespace Lib\UntisImport\Parser;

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

        $words = preg_split('/\t+/', $line);

        if ($words === false || count($words) < 9) {
            throw new \InvalidArgumentException(
                'Invalid lesson line: expected at least 9 columns.'
            );
        }

        return new LessonEntry(
            teacherShort: trim($words[0]),
            weekday: WeekDay::from((int) $words[1]),
            period: (int) $words[2],
            subjectShort: trim($words[3]),
            roomShort: trim($words[4]),
            untisLessonId: (int) $words[5],
            classShort: trim($words[7]),
            weekPattern: new WeekPattern(trim($words[8])),
            couplingId: isset($words[9])
                ? (int) trim($words[9])
                : 0,
        );
    }
}