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
use LueBits\Component\JSchedule\Site\Service\FrontendAccessService;

final class DisplayController extends BaseController implements ContainerAwareInterface
{
    protected $default_view = 'day';

    public function display($cachable = false, $urlparams = [])
    {
        // woraround for skipping authentication
        $view = $this->input->getCmd('view', 'day');
        if (
            $view !== 'auth'
            && !$this->isAuthenticated()
        ) {
            $this->input->set('view', 'auth');
        }

        return parent::display($cachable, $urlparams);
    }

    private function isAuthenticated(): bool
    {
        $access = $this->getContainer()->get(FrontendAccessService::class);

        return $access->isAuthenticated();
    }
}
