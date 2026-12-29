<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use LueBits\Component\JSchedule\Site\Enum\LessonPresentationMode;
use LueBits\Component\JSchedule\Site\Service\Presentation\AutoMergePresentationStrategy;
use LueBits\Component\JSchedule\Site\Service\Presentation\ConfiguredGroupsPresentationStrategy;
use LueBits\Component\JSchedule\Site\Service\Presentation\SingleLessonPresentationStrategy;

final class LessonPresentationAggregator implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    public function aggregate(array $lessons): array
    {
        $params = ComponentHelper::getParams('com_jschedule');

        $mode = LessonPresentationMode::from(
            $params->get(
                'aggregation_type',
                LessonPresentationMode::SINGLE->value
            )
        );

        $container = $this->getContainer();
        $strategy = match ($mode) {

            LessonPresentationMode::SINGLE =>
            $container->get(SingleLessonPresentationStrategy::class),

            LessonPresentationMode::CONFIGURED_GROUPS =>
            $container->get(ConfiguredGroupsPresentationStrategy::class),

            LessonPresentationMode::AUTO_MERGE =>
            $container->get(AutoMergePresentationStrategy::class),
        };

        return $strategy->aggregate($lessons);
    }
}
