<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Application\Import;

use DateTimeImmutable;

final readonly class ImportResult
{
    private function __construct(
        public bool $success,

        public int $lessonSubstitutions,
        public int $supervisionSubstitutions,

        public int $mergedSubstitutions,
        public int $mergedSupervisions,

        public array $messages,

        public \DateTimeImmutable $executedAt,
    ) {}

    public static function success(
        int $lessonSubstitutions,
        int $supervisionSubstitutions,
        int $mergedSubstitutions,
        int $mergedSupervisions,
        array $messages = [],
    ): self {
        return new self(
            success: true,
            lessonSubstitutions: $lessonSubstitutions,
            supervisionSubstitutions: $supervisionSubstitutions,
            mergedSubstitutions: $mergedSubstitutions,
            mergedSupervisions: $mergedSupervisions,
            messages: $messages,
            executedAt: new DateTimeImmutable(),
        );
    }

    public static function failure(
        array $messages,
    ): self {
        return new self(
            success: false,
            lessonSubstitutions: 0,
            supervisionSubstitutions: 0,
            mergedSubstitutions: 0,
            mergedSupervisions: 0,
            messages: $messages,
            executedAt: new DateTimeImmutable(),
        );
    }
}
