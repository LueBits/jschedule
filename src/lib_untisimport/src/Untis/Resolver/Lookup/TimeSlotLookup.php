<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver\Lookup;

use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class TimeSlotLookup
{
    /**
     * @var array<string, TimeSlot>
     */
    private array $slots = [];

    /**
     * @param iterable<TimeSlot> $timeSlots
     */
    public function __construct(iterable $timeSlots)
    {
        foreach ($timeSlots as $slot) {
            $key = $this->buildKey(
                $slot->weekday,
                $slot->periodNumber,
            );

            $this->slots[$key] = $slot;
        }
    }

    public function get(
        Weekday $weekday,
        int $periodNumber,
    ): TimeSlot {
        $key = $this->buildKey(
            $weekday,
            $periodNumber,
        );

        return $this->slots[$key]
            ?? throw UnknownReferenceException::timeSlot($key);
    }

    private function buildKey(
        Weekday $weekday,
        int $periodNumber,
    ): string {
        return sprintf(
            '%d-%d',
            $weekday->value,
            $periodNumber,
        );
    }
}
