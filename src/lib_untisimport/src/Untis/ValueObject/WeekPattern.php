<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\ValueObject;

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

    public function isActiveInWeek(int $calendarWeek): bool
    {
        if ($calendarWeek < 1) {
            return false;
        }

        $index = $calendarWeek - 1;

        if (!isset($this->pattern[$index])) {
            return false;
        }

        return $this->pattern[$index] === '1';
    }

    public function isCancelledInWeek(int $calendarWeek): bool
    {
        if ($calendarWeek < 1) {
            return false;
        }

        $index = $calendarWeek - 1;

        if (!isset($this->pattern[$index])) {
            return false;
        }

        return $this->pattern[$index] === 'x';
    }

    public function hasDataForWeek(int $calendarWeek): bool
    {
        if ($calendarWeek < 1) {
            return false;
        }

        $index = $calendarWeek - 1;

        if (!isset($this->pattern[$index])) {
            return false;
        }

        return $this->pattern[$index] !== '-';
    }

    /**
     * @return list<int>
     */
    public function getActiveWeeks(): array
    {
        $weeks = [];

        for ($i = 0; $i < strlen($this->pattern); $i++) {
            if ($this->pattern[$i] === '1') {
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
