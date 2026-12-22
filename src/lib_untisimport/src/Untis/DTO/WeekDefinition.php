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
