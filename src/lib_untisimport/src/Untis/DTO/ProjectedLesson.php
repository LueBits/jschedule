<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\DTO;

use LueBits\UntisImport\Untis\Enum\WeekState;

final readonly class ProjectedLesson
{
    public function __construct(
        public ResolvedLesson $lesson,
        public int $calendarWeek,
        public WeekState $state,
    ) {}

    public function isActive(): bool
    {
        return $this->state === WeekState::Active;
    }

    public function isCancelled(): bool
    {
        return $this->state === WeekState::Cancelled;
    }

    public function isAdditionalLesson(): bool
    {
        return $this->lesson->rawLesson->untisLessonId === 0
            && $this->state === WeekState::Active;
    }

    public function isRegularLesson(): bool
    {
        return $this->lesson->rawLesson->untisLessonId > 0;
    }
}
