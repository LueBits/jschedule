<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;

use LueBits\Component\JSchedule\Site\Service\DayOverviewService;
use LueBits\Component\JSchedule\Site\Service\PresentationDateResolver;

final class DayModel extends BaseDatabaseModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    private ?DayOverviewService $overviewService = null;
    private ?PresentationDateResolver $dateResolver = null;

    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }

    private function getOverviewService(): DayOverviewService
    {
        if ($this->overviewService === null) {
            $this->overviewService = $this->getContainer()->get(DayOverviewService::class);
        }
        return $this->overviewService;
    }

    private function getDateResolver(): PresentationDateResolver
    {
        if ($this->dateResolver === null) {
            $this->dateResolver = $this->getContainer()->get(PresentationDateResolver::class);
        }
        return $this->dateResolver;
    }

    public function getSelectedDate(): string
    {
        return $this->getDateResolver()->resolve();
    }

    public function getOverview(string $date): object
    {
        return $this->getOverviewService()->getOverview($date);
    }
}
