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

use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\DTO\Supervision;
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;

final readonly class UntisResolver
{
    public function __construct(
        private LessonResolver $lessonResolver,
        private SupervisionResolver $supervisionResolver,
    ) {}

    /**
     * @return ResolvedLesson[]
     */
    public function resolveLessons(array $lessons): array
    {
        return array_map(
            fn(Lesson $lesson) => $this->lessonResolver->resolve($lesson),
            $lessons,
        );
    }

    /**
     * @return ResolvedSupervision[]
     */
    public function resolveSupervisions(array $supervisions): array
    {
        return array_map(
            fn(Supervision $supervision) => $this->supervisionResolver->resolve($supervision),
            $supervisions,
        );
    }
}
