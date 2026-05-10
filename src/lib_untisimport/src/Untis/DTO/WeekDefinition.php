<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use DateTimeImmutable;

final readonly class WeekDefinition
{
    public function __construct(
        public int $calendarWeek,
        public string $displayDate,
        public DateTimeImmutable $weekStartDate,
        public int $schoolWeek,
    ) {}
}
