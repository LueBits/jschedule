<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Controller;

use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareTrait;
use Lenne\Component\JSchedule\Site\Service\FrontendAccessService;

abstract class BaseController extends \Joomla\CMS\MVC\Controller\BaseController
{
    use ContainerAwareTrait;

    protected function requireFrontendAuthentication(): void
    {
        $access = $this->getContainer()->get(FrontendAccessService::class);

        if ($access->isAuthenticated()) {
            return;
        }

        $this->setRedirect(
            Route::_('index.php?option=com_jschedule&view=auth', false)
        );

        $this->redirect();
    }
}
