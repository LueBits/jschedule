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

use LueBits\UntisImport\Untis\Enum\Weekday;

readonly class LessonIdentity
{
    public function __construct(
        public Weekday $weekday,
        public int $period,
        public string $classShortName,
        public int $couplingId,
    ) {}

    public function equals(LessonIdentity $other): bool
    {
        return $this->weekday === $other->weekday
            && $this->period === $other->period
            && $this->classShortName === $other->classShortName
            && $this->couplingId === $other->couplingId;
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->weekday->value,
            $this->period,
            $this->classShortName,
            $this->couplingId,
        ]);
    }
}
