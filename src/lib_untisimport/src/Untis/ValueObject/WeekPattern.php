<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\ValueObject;

use LueBits\UntisImport\Untis\Enum\WeekState;

final readonly class WeekPattern
{
    private const MAX_WEEKS = 53;

    public function __construct(
        private string $pattern,
    ) {
        $this->validate($pattern);
    }

    public function toString(): string
    {
        return $this->pattern;
    }

    public function getStateForWeek(int $calendarWeek): WeekState
    {
        if ($calendarWeek < 1) {
            return WeekState::NoData;
        }

        $index = $calendarWeek - 1;

        if (!isset($this->pattern[$index])) {
            return WeekState::NoData;
        }

        return WeekState::from($this->pattern[$index]);
    }

    public function isActiveInWeek(int $calendarWeek): bool
    {
        return $this->getStateForWeek($calendarWeek) === WeekState::Active;
    }

    public function isCancelledInWeek(int $calendarWeek): bool
    {
        return $this->getStateForWeek($calendarWeek) === WeekState::Cancelled;
    }

    public function hasDataForWeek(int $calendarWeek): bool
    {
        return $this->getStateForWeek($calendarWeek) !== WeekState::NoData;
    }

    /**
     * @return list<int>
     */
    public function getActiveWeeks(): array
    {
        $weeks = [];

        for ($i = 0; $i < strlen($this->pattern); $i++) {
            if (WeekState::from($this->pattern[$i]) === WeekState::Active) {
                $weeks[] = $i + 1;
            }
        }

        return $weeks;
    }

    public function equals(self $other): bool
    {
        return $this->pattern === $other->pattern;
    }

    private function validate(string $pattern): void
    {
        if ($pattern === '') {
            throw new \InvalidArgumentException(
                'WeekPattern must not be empty.'
            );
        }

        if (strlen($pattern) > self::MAX_WEEKS) {
            throw new \InvalidArgumentException(
                'WeekPattern must not exceed 53 characters.'
            );
        }

        if (!preg_match('/^[10x-]+$/', $pattern)) {
            throw new \InvalidArgumentException(
                'WeekPattern contains invalid characters.'
            );
        }
    }
}
