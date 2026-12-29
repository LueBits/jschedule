<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareTrait;
use LueBits\Component\JSchedule\Site\Service\FrontendAccessService;

abstract class BaseController extends \Joomla\CMS\MVC\Controller\BaseController
{
    use ContainerAwareTrait;

    protected function requireFrontendAuthentication(): void
    {
        $access = $this->getContainer()->get(FrontendAccessService::class);

        if ($access->isAuthenticated()) {
            return;
        }

        $app = Factory::getApplication();
        $itemId = $app->getInput()->getInt('Itemid');

        $url = 'index.php?option=com_jschedule&view=auth';
        if ($itemId) {
            $url .= '&Itemid=' . $itemId;
        }

        $this->setRedirect(Route::_($url, false));
        $this->redirect();
    }
}
