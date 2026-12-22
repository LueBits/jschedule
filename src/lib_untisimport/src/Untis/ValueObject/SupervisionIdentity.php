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

use DateTimeImmutable;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Enum\SubstitutionType;

final readonly class SupervisionIdentity
{
    public function __construct(
        public string $corridorShortName,
        public int $period,
        public string $teacherShortName,
        public SubstitutionType $type,

        // temporal dimension (mutually exclusive usage)
        public ?Weekday $weekday,
        public ?DateTimeImmutable $date,
    ) {}

    public function equals(self $other): bool
    {
        return $this->corridorShortName === $other->corridorShortName
            && $this->period === $other->period
            && $this->teacherShortName === $other->teacherShortName
            && $this->type === $other->type
            && $this->weekday === $other->weekday
            && $this->compareDates($other->date);
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->corridorShortName,
            $this->period,
            $this->teacherShortName,
            $this->weekday?->value ?? $this->date?->format('N') ?? '-'
        ]);
    }

    private function compareDates(?DateTimeImmutable $other): bool
    {
        if ($this->date === null && $other === null) {
            return true;
        }

        if ($this->date === null || $other === null) {
            return false;
        }

        return $this->date->format('Ymd') === $other->format('Ymd');
    }
}
