<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\DTO\Supervision;
use Lenne\UntisImport\Untis\Enum\SubstitutionType;
use Lenne\UntisImport\Untis\Enum\WeekDay;

final class SupervisionParser
{
    public function parseLine(string $line): Supervision
    {
        $line = trim($line);

        if ($line === '') {
            throw new \InvalidArgumentException(
                'Supervision line must not be empty.'
            );
        }

        $columns = explode("\t", $line);

        if ($columns === false || count($columns) < 6) {
            throw new \InvalidArgumentException(
                'Invalid supervision line: expected 6 columns.'
            );
        }

        $type = SubstitutionType::from((int) trim($columns[5]));

        $weekday = null;
        $date = null;

        if ($type === SubstitutionType::BasePlan) {
            $weekday = WeekDay::from((int) trim($columns[0]));
        } else {
            $date = DateTimeImmutable::createFromFormat(
                'Ymd',
                trim($columns[0])
            );

            if ($date === false) {
                throw new \InvalidArgumentException(
                    sprintf(
                        'Invalid supervision date "%s".',
                        $columns[0]
                    )
                );
            }
        }

        return new Supervision(
            weekday: $weekday,
            date: $date,
            period: (int) trim($columns[1]),
            corridorShortName: trim($columns[2]),
            teacherShortName: trim($columns[3]),
            substituteTeacherShortName: trim($columns[4]) !== ''
                ? trim($columns[4])
                : null,
            type: $type,
        );
    }
}
