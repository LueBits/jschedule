<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class ProjectedDay
{
    /**
     * @param ProjectedLesson[] $lessons
     */
    public function __construct(
        public WeekDay $weekday,
        public array $lessons,
    ) {
    }
}
