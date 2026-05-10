<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver\Lookup;

use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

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
                $slot->weekDay,
                $slot->periodNumber,
            );

            $this->slots[$key] = $slot;
        }
    }

    public function get(
        WeekDay $weekDay,
        int $periodNumber,
    ): TimeSlot {
        $key = $this->buildKey(
            $weekDay,
            $periodNumber,
        );

        return $this->slots[$key]
            ?? throw UnknownReferenceException::timeSlot($key);
    }

    private function buildKey(
        WeekDay $weekDay,
        int $periodNumber,
    ): string {
        return sprintf(
            '%d-%d',
            $weekDay->value,
            $periodNumber,
        );
    }
}
