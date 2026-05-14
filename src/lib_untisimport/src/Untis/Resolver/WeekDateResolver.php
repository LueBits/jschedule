<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class WeekDateResolver
{
    public function resolve(
        int $year,
        int $calendarWeek,
        WeekDay $weekday,
    ): DateTimeImmutable {
        return (new DateTimeImmutable())
            ->setISODate(
                $year,
                $calendarWeek,
                $weekday->value,
            )
            ->setTime(0, 0);
    }
}
