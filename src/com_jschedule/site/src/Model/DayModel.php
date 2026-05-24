<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use Lenne\Component\JSchedule\Site\Service\DayOverviewService;
use Lenne\Component\JSchedule\Site\Service\PresentationDateResolver;

final class DayModel extends BaseDatabaseModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    private DayOverviewService $overviewService;

    private PresentationDateResolver $dateResolver;

    public function __construct(array $config = [])
    {
        parent::__construct($config);

        $container = Factory::getContainer();

        $this->db ??= $container->get(DatabaseInterface::class);

        $this->overviewService = $container->get(
            DayOverviewService::class
        );

        $this->dateResolver = $container->get(
            PresentationDateResolver::class
        );
    }

    public function getSelectedDate(): string
    {
        return $this->dateResolver->resolve();
    }

    public function getOverview(string $date): object
    {
        return $this->overviewService->getOverview($date);
    }
}