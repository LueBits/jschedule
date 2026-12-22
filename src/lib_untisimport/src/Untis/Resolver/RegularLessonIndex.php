<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver;

use LueBits\UntisImport\Untis\DTO\ProjectedLesson;
use LueBits\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class RegularLessonIndex
{
    /**
     * @param array<string, ProjectedLesson> $lessons
     */
    public function __construct(
        private array $lessons,
    ) {
    }

    public function has(
        LessonIdentity $identity,
    ): bool {
        return isset(
            $this->lessons[$identity->toHash()]
        );
    }

    public function get(
        LessonIdentity $identity,
    ): ?ProjectedLesson {
        return $this->lessons[
            $identity->toHash()
        ] ?? null;
    }
}
