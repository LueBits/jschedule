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

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use LueBits\Component\JSchedule\Site\Service\FrontendAccessService;

final class AuthController extends BaseController implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    public function login(): void
    {
        $this->checkToken();
        $app = Factory::getApplication();
        
        /** @var FrontendAccessService $access */
        $access = $this->getContainer()->get(FrontendAccessService::class);
        
        $password = (string) $app->getInput()->getString('password');
        $itemId = $app->getInput()->getInt('Itemid');

        if ($access->authenticate($password)) {
            $url = 'index.php?option=com_jschedule&view=day';
            if ($itemId) {
                $url .= '&Itemid=' . $itemId;
            }

            $this->setRedirect(Route::_($url, false));

            return;
        }

        $url = 'index.php?option=com_jschedule&view=auth&error=1';
        if ($itemId) {
            $url .= '&Itemid=' . $itemId;
        }

        $this->setRedirect(Route::_($url, false));
    }

    public function logout(): void
    {
        /** @var FrontendAccessService $access */
        $access = $this->getContainer()->get(FrontendAccessService::class);

        $access->logout();

        $app = Factory::getApplication();
        $itemId = $app->getInput()->getInt('Itemid');

        $url = 'index.php?option=com_jschedule&view=auth';
        if ($itemId) {
            $url .= '&Itemid=' . $itemId;
        }

        $this->setRedirect(Route::_($url, false));
    }
}
