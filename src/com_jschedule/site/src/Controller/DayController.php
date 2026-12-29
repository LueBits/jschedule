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

defined('_JEXEC') or die;

use Joomla\DI\ContainerAwareInterface;

class DayController extends BaseController implements ContainerAwareInterface
{
    protected $default_view = 'day';

    public function display($cachable = false, $urlparams = []): void
    {
        $this->requireFrontendAuthentication();

        parent::display($cachable, $urlparams);
    }

    public function fragment()
    {
        $this->checkToken('get');
        $this->requireFrontendAuthentication();

        $view = $this->getView('day', 'raw');
        $view->display('fragment');
    }
}
