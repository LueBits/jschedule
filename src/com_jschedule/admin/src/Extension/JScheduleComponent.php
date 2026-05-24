<?php

namespace Lenne\Component\JSchedule\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\MVC\Factory\MVCFactoryServiceInterface;
use Joomla\CMS\MVC\Factory\MVCFactoryServiceTrait;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;

use Lenne\Component\JSchedule\Site\Service\DayOverviewService;
use Lenne\Component\JSchedule\Site\Service\LessonPresentationAggregator;
use Lenne\Component\JSchedule\Site\Service\PresentationDateResolver;

class JScheduleComponent extends MVCComponent implements
    MVCFactoryServiceInterface,
    ContainerAwareInterface
{
    use MVCFactoryServiceTrait;
    use ContainerAwareTrait;

    public function boot(CMSApplicationInterface $app): void
    {
        if (!$app->isClient('site')) {
            return;
        }

        $container = $this->getContainer();

        $container->set(
            LessonPresentationAggregator::class,
            fn() => new LessonPresentationAggregator()
        );

        $container->set(
            DayOverviewService::class,
            fn() => new DayOverviewService(
                $container->get(DatabaseInterface::class),
                $container->get(LessonPresentationAggregator::class),
            )
        );

        $container->set(
            PresentationDateResolver::class,
            fn() => new PresentationDateResolver()
        );
    }
}
