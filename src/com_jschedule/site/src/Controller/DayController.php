<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;

class DayController extends BaseController
{
    protected $default_view = 'day';

    public function fragment()
    {
        $this->checkToken('get');

        $view = $this->getView('day', 'raw'); // 'raw' statt 'html'
        $view->display('fragment');
    }
}
