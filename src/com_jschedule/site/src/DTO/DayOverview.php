<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\DTO;

defined('_JEXEC') or die;

final readonly class DayOverview
{
    /**
     * @param DailyHint[] $dailyHints
     * @param PresentedLesson[] $lessons
     * @param PresentedSupervision[] $supervisions
     * @param string[] $lastUpdates
     */
    public function __construct(
        public string $date,
        public array $dailyHints,
        public array $lessons,
        public array $supervisions,
        public array $lastUpdates
    ) {}
}
