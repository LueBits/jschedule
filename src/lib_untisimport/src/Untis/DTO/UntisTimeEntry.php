<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;

final readonly class UntisTimeEntry
{
    public function __construct(
        public WeekDay $weekDay,
        public int $lessonCount,
        public int $periodNumber,
        public UntisTime $startTime,
        public UntisTime $endTime,
    ) {}
}
