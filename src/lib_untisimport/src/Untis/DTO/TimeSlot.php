<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\DTO;

use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\ValueObject\UntisTime;

final readonly class TimeSlot
{
    public function __construct(
        public Weekday $weekday,
        public int $lessonCount,
        public int $periodNumber,
        public UntisTime $startTime,
        public UntisTime $endTime,
    ) {}
}
