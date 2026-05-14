<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\Enum\Weekday;

final readonly class WeekDateResolver
{
    public function resolve(
        int $year,
        int $calendarWeek,
        Weekday $weekday,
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
