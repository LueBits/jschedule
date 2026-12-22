<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service\Presentation;

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Site\DTO\CoupledLesson;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;

interface LessonPresentationStrategyInterface
{
    /**
     * @var CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array;
}
