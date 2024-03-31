<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2020 John Smith. All rights reserved.
 * @license     GNU General Public License version 3; see LICENSE
 */

namespace Lenne\Component\JSchedule\Administrator\View\Schedules;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Lenne\Component\JSchedule\Administrator\Helper\JScheduleHelper;

/**
 * Main "Hello World" Admin View
 */
class HtmlView extends BaseHtmlView
{
    /**
     * An array of items.
     *
     * @var    array
     * @since  3.9.0
     */
    protected $items;

    /**
     * The model state
     *
     * @var    array
     * @since  3.9.0
     */
    protected $state;

    /**
     * The pagination object
     *
     * @var    Pagination
     * @since  3.9.0
     */
    protected $pagination;

    /**
     * Form object for search filters
     *
     * @var    Form
     * @since  3.9.0
     */
    public $filterForm;

    /**
     * The active search filters
     *
     * @var    array
     * @since  1.6
     */
    public $activeFilters;

    /**
     * Display the Schedules view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // Get application
        $app = Factory::getApplication();
        $context = "jschedule.list.admin.schedule";

        // Get data from the model
        $this->delDateMax    = date_create()->format("Y-m-d");
        /** @var SchedulesModel $model */
        $model               = $this->getModel();
        $this->items         = $model->getItems();
        $this->state         = $model->getState();
        $this->pagination    = $model->getPagination();
        $this->filterForm    = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        $this->sortDirection    = $this->state->get('list.direction');
        $this->sortColumn       = $this->state->get('list.ordering');
        $this->filter_order     = $app->getUserStateFromRequest($context . 'filter_order', 'filter_order', 'teacher_token', 'cmd');
        $this->filter_order_Dir = $app->getUserStateFromRequest($context . 'filter_order_Dir', 'filter_order_Dir', 'asc', 'cmd');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            // echo implode('<br />', $errors);
            // die();
            throw new \Exception(implode('<br />', $errors));
            // JError::raiseError(500, implode('<br />', $errors));

            // return false;
        }

        // Set the submenu
        JScheduleHelper::addSubmenu('schedules');

        // Set the toolbar and number of found items
        $this->addToolBar();

        // Display the template
        parent::display($tpl);

        // Set the document title
        $this->setDocumentTitle(Text::_('COM_JSCHEDULE_SCHEDULES_TITLE'));
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function addToolBar()
    {
        $user  = Factory::getApplication()->getIdentity();
        // What Access Permissions does this user have? What can (s)he do?
        $canDo = ContentHelper::getActions('com_jschedule');
        $title = Text::_('COM_JSCHEDULE_SCHEDULES_TITLE');
        // if ($this->pagination->total) {
        //     $title .= "<span style='font-size: 0.5em; vertical-align: middle;'> (" . $this->pagination->total . ")</span>";
        // }

        ToolbarHelper::title($title);

        /** @var Toolbar $toolbar */
        $toolbar = Toolbar::getInstance();

        if ($canDo->get('core.create')) {
            $toolbar->addNew('schedule.add');
        }



        // if ($this->canDo->get('core.create')) {
        //     $toolbar->addNew('schedule.add');
        //     // $toolbar->new('schedule.add');
        //     // ToolbarHelper::addNew('schedule.add');
        // }
        if ($canDo->get('core.edit')) {
            $toolbar->edit('schedule.edit');
            // ToolbarHelper::editList('schedule.edit');
        }
        if ($canDo->get('core.delete')) {
            // $toolbar->confirmButton('delete', 'COM_ACTIONLOGS_TOOLBAR_PURGE', 'schedules.delete')
            //     ->message('COM_ACTIONLOGS_PURGE_CONFIRM')
            //     ->listCheck(false);
            $toolbar->delete('schedules.delete');
            // ToolbarHelper::deleteList('', 'schedules.delete');
        }
        // Options button.
        if ($canDo->get('core.admin')) {
            $toolbar->preferences('com_jschedule');
            // ToolbarHelper::preferences('com_jschedule');
        }
    }
}
