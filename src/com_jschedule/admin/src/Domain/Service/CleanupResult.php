<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Service;

final readonly class CleanupResult
{
    public function __construct(
        public int $deletedLessons,
        public int $deletedSupervisions,
        public int $deletedDailyHints,
        public int $deletedImportLogs,
        public int $deletedStageLessons,
        public int $deletedStageSupervisions,
    ) {}

    public function getTotalDeleted(): int
    {
        return
            $this->deletedLessons
            + $this->deletedSupervisions
            + $this->deletedDailyHints
            + $this->deletedImportLogs
            + $this->deletedStageLessons
            + $this->deletedStageSupervisions;
    }
}
