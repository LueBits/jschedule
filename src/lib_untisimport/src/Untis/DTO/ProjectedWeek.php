<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

final readonly class ProjectedWeek
{
    /**
     * @param ProjectedDay[] $days
     */
    public function __construct(
        public int $calendarWeek,
        public array $days,
    ) {
    }
}
