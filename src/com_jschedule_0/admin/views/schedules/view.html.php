<?php
    use Joomla\CMS\MVC\View\HtmlView;
    use Joomla\CMS\Factory;
    use Joomla\CMS\Helper\ContentHelper;
    use Joomla\CMS\Language\Text;
    use Joomla\CMS\Toolbar\ToolbarHelper;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * Schedules View
 *
 * @since  0.0.1
 */
class JScheduleViewSchedules extends HtmlView
{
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
        $this->delDateMax       = date_create()->format("Y-m-d");
        $this->items            = $this->get('Items');
        $this->pagination       = $this->get('Pagination');
        $this->state            = $this->get('State');
        $this->sortDirection    = $this->state->get('list.direction');
        $this->sortColumn       = $this->state->get('list.ordering');
        $this->filter_order     = $app->getUserStateFromRequest($context . 'filter_order', 'filter_order', 'teacher_token', 'cmd');
        $this->filter_order_Dir = $app->getUserStateFromRequest($context . 'filter_order_Dir', 'filter_order_Dir', 'asc', 'cmd');
        $this->filterForm       = $this->get('FilterForm');
        $this->activeFilters    = $this->get('ActiveFilters');

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JError::raiseError(500, implode('<br />', $errors));

            return false;
        }

        // Set the submenu
        JScheduleHelper::addSubmenu('schedules');

        // Set the toolbar and number of found items
        $this->addToolBar();

        // Display the template
        parent::display($tpl);

        // Set the document
        $this->setDocument();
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
        $title = Text::_('COM_JSCHEDULE_SCHEDULES_TITLE');
        if ($this->pagination->total) {
            $title .= "<span style='font-size: 0.5em; vertical-align: middle;'> (" . $this->pagination->total . ")</span>";
        }

        ToolbarHelper::title($title);

        if ($this->canDo->get('core.create')) {
            ToolbarHelper::addNew('schedule.add');
        }
        if ($this->canDo->get('core.edit')) {
            ToolbarHelper::editList('schedule.edit');
        }
        if ($this->canDo->get('core.delete')) {
            ToolbarHelper::deleteList('', 'schedules.delete');
        }
        // Options button.
        if ($this->canDo->get('core.admin')) {
            ToolbarHelper::preferences('com_jschedule');
        }
    }

    /**
     * Method to set up the document properties
     *
     * @return void
     */
    protected function setDocument()
    {
        $document = Factory::getDocument();
        $document->setTitle(Text::_('COM_JSCHEDULE_SCHEDULES_TITLE'));
    }
}
