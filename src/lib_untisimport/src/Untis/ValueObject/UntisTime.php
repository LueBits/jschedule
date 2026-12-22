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

final readonly class UntisTime
{
    public function __construct(
        public int $hours,
        public int $minutes,
    ) {}

    public static function fromString(string $hhmm): self
    {
        return new self(
            hours: (int) substr($hhmm, 0, 2),
            minutes: (int) substr($hhmm, 2, 2),
        );
    }

    public function toDateTimeImmutable(): \DateTimeImmutable
    {
        return \DateTimeImmutable::createFromFormat('Hi', sprintf('%02d%02d', $this->hours, $this->minutes));
    }

    public function __toString(): string
    {
        return sprintf('%02d:%02d', $this->hours, $this->minutes);
    }
}
