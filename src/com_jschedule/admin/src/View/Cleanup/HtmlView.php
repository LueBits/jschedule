<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Cleanup;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

final class HtmlView extends BaseHtmlView
{
    public string $defaultCutoffDate;

    public function display($tpl = null): void
    {
        // "1st August last year" -> Setzt den Tag auf den 1. und den Monat auf August des Vorjahres
        $this->defaultCutoffDate = Factory::getDate('first day of August last year')->format('Y-m-d');

        $this->addToolbar();

        parent::display($tpl);
    }

    private function addToolbar(): void
    {
        ToolbarHelper::title(
            Text::_('COM_JSCHEDULE_CLEANUP_TITLE'),
            'wrench'
        );

        ToolbarHelper::custom(task: 'cleanup.executeCleanup', icon: 'trash', alt: Text::_('COM_JSCHEDULE_CLEANUP_EXECUTE'), listSelect: false);
        ToolbarHelper::preferences('com_jschedule');
    }
}
