<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service\Presentation;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Site\DTO\CoupledLesson;
use Lenne\Component\JSchedule\Site\DTO\PresentedLesson;

interface LessonPresentationStrategyInterface
{
    /**
     * @var CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array;
}
