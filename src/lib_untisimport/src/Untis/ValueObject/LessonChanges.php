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

use LueBits\UntisImport\Untis\Enum\LessonChangeType;

final readonly class LessonChanges
{
    public function __construct(
        private int $flags = 0,
    ) {}

    public function has(
        LessonChangeType $type,
    ): bool {
        return ($this->flags & $type->value) !== 0;
    }

    public function add(
        LessonChangeType $type,
    ): self {
        return new self(
            $this->flags | $type->value,
        );
    }

    public function isEmpty(): bool
    {
        return $this->flags === 0;
    }

    public function toInt(): int
    {
        return $this->flags;
    }
}
