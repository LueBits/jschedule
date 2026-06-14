<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\View\Masterdata;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Lenne\Component\JSchedule\Administrator\Model\MasterdataModel;

final class HtmlView extends BaseHtmlView
{
    public array $teachers = [];
    public array $subjects = [];
    public array $rooms = [];

    public string $activeLayout = 'teachers';

    public function display($tpl = null): void
    {
        /** @var MasterdataModel $model */
        $model = $this->getModel();

        $this->activeLayout = $this->getLayout() ?: 'teachers';
//        $this->pagination = $model->getPagination();

        match ($this->activeLayout) {
            'teachers' => $this->teachers = $model->getTeachers(),
            'subjects' => $this->subjects = $model->getSubjects(),
            'rooms'    => $this->rooms = $model->getRooms(),
            default    => $this->teachers = $model->getTeachers(),
        };

        ToolbarHelper::title(Text::_('COM_JSCHEDULE_MASTERDATA'), 'database');

        $this->addSubmenu();

        parent::display($tpl);
    }

    private function addSubmenu(): void
    {
        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&layout=teachers'),
            'Teachers'
        );

        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&layout=subjects'),
            'Subjects'
        );

        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=masterdata&layout=rooms'),
            'Rooms'
        );
    }
}
