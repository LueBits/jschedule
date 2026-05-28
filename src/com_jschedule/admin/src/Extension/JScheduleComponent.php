<?php

namespace Lenne\Component\JSchedule\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\MVC\Factory\MVCFactoryServiceInterface;
use Joomla\CMS\MVC\Factory\MVCFactoryServiceTrait;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;

class JScheduleComponent extends MVCComponent implements
    MVCFactoryServiceInterface,
    ContainerAwareInterface
{
    use MVCFactoryServiceTrait;
    use ContainerAwareTrait;
}
