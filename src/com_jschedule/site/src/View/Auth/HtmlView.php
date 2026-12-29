<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\View\Auth;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public bool $hasError = false;
    public int $itemid = 0;

    public function display($tpl = null): void
    {
        $input = Factory::getApplication()->getInput();

        $this->hasError = (bool) $input->getInt('error', 0);
        $this->itemid = (int) $input->getInt('Itemid', 0);

        parent::display($tpl);
    }
}