<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Masterdata;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Model\MasterdataModel;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];
    public string $activeLayout = 'teachers';
    public string $activeSource = 'teachers';

    public function display($tpl = null): void
    {
        /** @var MasterdataModel $model */
        $model = $this->getModel();

        $app = Factory::getApplication();
        $this->activeSource = $app->getInput()->getCmd('src', 'teachers');
        $this->activeLayout = match ($this->activeSource) {
            'subjects', 'rooms', 'corridors', 'classes' => 'list',
            default             => 'teachers',
        };
        $this->setLayout($this->activeLayout);

        $this->items = match ($this->activeSource) {
            'subjects' => $model->getSubjects(),
            'rooms'    => $model->getRooms(),
            'corridors' => $model->getCorridors(),
            'classes'  => $model->getSchoolClasses(),
            default    => $model->getTeachers(),
        };

        $subTitle = 'COM_JSCHEDULE_MASTERDATA_' . strtoupper($this->activeSource);
        ToolbarHelper::title(
            Text::_('COM_JSCHEDULE_MASTERDATA') . ': ' . Text::_($subTitle),
            'database'
        );

        $this->addSubmenu();
        parent::display($tpl);
    }

    private function addSubmenu(): void
    {
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&src=teachers'),
            Text::_('COM_JSCHEDULE_MASTERDATA_TEACHERS'),
            'fa fa-graduation-cap'
        );
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&src=subjects'),
            Text::_('COM_JSCHEDULE_MASTERDATA_SUBJECTS'),
            'fa fa-book-open'
        );
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&src=classes'),
            Text::_('COM_JSCHEDULE_MASTERDATA_CLASSES'),
            'fa fa-users'
        );
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&src=rooms'),
            Text::_('COM_JSCHEDULE_MASTERDATA_ROOMS'),
            'fa fa-door-open'
        );
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&src=corridors'),
            Text::_('COM_JSCHEDULE_MASTERDATA_CORRIDORS'),
            'fa fa-dungeon'
        );
    }
}
