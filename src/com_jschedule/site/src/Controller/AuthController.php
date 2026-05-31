<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use Lenne\Component\JSchedule\Site\Service\FrontendAccessService;

final class AuthController extends BaseController implements ContainerAwareInterface
{
    use ContainerAwareTrait;
    
    public function login(): void
    {
        $this->checkToken();
        $app = Factory::getApplication();

        $password = (string) $app->input->getString('password');

        /** @var FrontendAccessService $access */
        $access = $this->getContainer()->get(FrontendAccessService::class);

        if ($access->authenticate($password)) {
            $this->setRedirect(
                Route::_('index.php?option=com_jschedule&view=day', false)
            );

            return;
        }

        $this->setRedirect(
            Route::_('index.php?option=com_jschedule&view=auth&error=1', false)
        );
    }

    public function logout(): void
    {
        /** @var FrontendAccessService $access */
        $access = $this->getContainer()->get(FrontendAccessService::class);

        $access->logout();

        $this->setRedirect(
            Route::_('index.php?option=com_jschedule&view=auth', false)
        );
    }
}