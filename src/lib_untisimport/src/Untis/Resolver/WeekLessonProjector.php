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
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\Enum\WeekState;

final readonly class WeekLessonProjector
{
    public function project(
        ResolvedLesson $lesson,
        int $calendarWeek,
    ): ?ProjectedLesson {
        $state = $lesson
            ->rawLesson
            ->weekPattern
            ->getStateForWeek($calendarWeek);

        if (
            $state === WeekState::Inactive
            || $state === WeekState::NoData
        ) {
            return null;
        }

        return new ProjectedLesson(
            lesson: $lesson,
            calendarWeek: $calendarWeek,
            state: $state,
        );
    }
}
