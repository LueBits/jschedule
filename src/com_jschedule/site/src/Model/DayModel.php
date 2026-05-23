<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\ContainerAwareInterface;
use Lenne\Component\JSchedule\Site\Service\DayOverviewService;
use Joomla\DI\ContainerAwareTrait;

final class DayModel extends BaseDatabaseModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    private DayOverviewService $overviewService;

    public function __construct(
        array $config = [],
        private ?DatabaseInterface $db = null
    ) {
        parent::__construct($config);

        $container = Factory::getContainer();

        $this->db ??= $container->get(DatabaseInterface::class);

        $this->overviewService = $container->get(
            DayOverviewService::class
        );
    }

    public function getSelectedDate(): string
    {
        $input = Factory::getApplication()->getInput();

        return $input->getString('date')
            ?: date('Y-m-d');
    }

    public function getOverview(string $date): object
    {
        return $this->overviewService->getOverview($date);
    }
}