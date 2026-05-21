<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\DI\ContainerAwareInterface;

final class SupervisionsController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_SUPERVISION';

    public function getModel($name = 'Supervision', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
