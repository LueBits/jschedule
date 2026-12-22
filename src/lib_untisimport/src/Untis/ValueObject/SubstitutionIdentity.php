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

final readonly class SubstitutionIdentity extends LessonIdentity
{
    public function __construct(
        LessonIdentity $baseIdentity,
        public int $untisLessonId,
    ) {
        parent::__construct($baseIdentity->weekday, $baseIdentity->period, $baseIdentity->classShortName, $baseIdentity->couplingId);
    }

    public function equals(LessonIdentity $other): bool
    {
        if (!$other instanceof self) {
            return false;
        }

        return parent::equals($other)
            && $this->untisLessonId === $other->untisLessonId;
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->weekday->value,
            $this->period,
            $this->classShortName,
            $this->untisLessonId,
            $this->couplingId,
        ]);
    }
}
