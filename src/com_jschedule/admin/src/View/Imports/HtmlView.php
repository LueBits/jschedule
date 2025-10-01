<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2020 John Smith. All rights reserved.
 * @license     GNU General Public License version 3; see LICENSE
 */

namespace Lenne\Component\JSchedule\Administrator\View\Imports;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Lenne\Component\JSchedule\Administrator\Helper\JScheduleHelper;
use Lenne\Component\JSchedule\Administrator\Helper\TitleTrait;
use Lenne\Component\JSchedule\Administrator\Model\ImportsModel;
use Lenne\Component\JSchedule\Administrator\View\BaseHtmlView;

/**
 * Main Imports view
 */
class HtmlView extends BaseHtmlView
{
    use TitleTrait;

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
     * @var    mixed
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
     * Display the Imports view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // TODO: Is it the right way to grap at the session?
        $session = Factory::getApplication()->getSession();
        $context = "jschedule.list.admin.import";

        // Set the document title
        $this->setDefaultTitle('COM_JSCHEDULE_IMPORTS_TITLE');

        $this->warnForDisabledParameters();

        // Get data from the model
        $this->delDateMax    = date_create()->format("Y-m-d");
        /** @var ImportsModel $model */
        $model               = $this->getModel();
        $this->items         = $model->getItems();
        $this->state         = $model->getState();
        $this->pagination    = $model->getPagination();
        $this->filterForm    = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        $this->sortDirection    = $this->state->get('list.direction');
        $this->sortColumn       = $this->state->get('list.ordering');
        $this->filter_order     = $session->get($context . 'filter_order', 'teacher_token');
        $this->filter_order_Dir = $session->get($context . 'filter_order_Dir', 'asc');
        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule');

        // Set the submenu
        JScheduleHelper::addSubmenu('Imports');

        // Set the toolbar
        $this->addToolBar();

        // Display the template
        parent::display($tpl);
    }

    private function warnForDisabledParameters()
    {
        $params = ComponentHelper::getParams('com_jschedule');
        $scheduleEnabled = $params->get('schedule_import_enabled', 0, 'int');
        $supervisionEnabled = $params->get('supervision_import_enabled', 0, 'int');

        // Check for parameters
        if (!$scheduleEnabled && !$supervisionEnabled) {
            $app = Factory::getApplication();
            $app->enqueueMessage(
                Text::_('COM_JSCHEDULE_IMPORTS_NO_IMPORT_ENABLED'),
                'warning'
            );
        }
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
        ToolbarHelper::title($this->buildTitle('COM_JSCHEDULE_IMPORTS_TITLE', $this->pagination));

        $canDo = ContentHelper::getActions('com_jschedule');
        if ($canDo->get('core.create')) {
            ToolbarHelper::addNew('import.add');
        }
        // Options button.
        if ($canDo->get('core.admin')) {
            ToolbarHelper::preferences('com_jschedule');
        }
    }
}
