<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver;

use DateTimeImmutable;
use LueBits\UntisImport\Untis\Enum\Weekday;

final readonly class WeekDateResolver
{
    public function resolve(
        int $year,
        int $calendarWeek,
        Weekday $weekday,
    ): DateTimeImmutable {
        $now = new DateTimeImmutable();
        return $now->setISODate(
            $year,
            $calendarWeek,
            $weekday->value,
        )
            ->setTime(0, 0);
    }
}
