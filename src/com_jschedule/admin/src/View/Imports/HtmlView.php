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
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Lenne\Component\JSchedule\Administrator\Helper\JScheduleHelper;
use Lenne\Component\JSchedule\Administrator\Model\ImportsModel;

/**
 * Main Imports view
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
        // Get application
        $app = Factory::getApplication();
        $context = "jschedule.list.admin.import";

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
        $this->filter_order     = $app->getUserStateFromRequest($context . 'filter_order', 'filter_order', 'teacher_token', 'cmd');
        $this->filter_order_Dir = $app->getUserStateFromRequest($context . 'filter_order_Dir', 'filter_order_Dir', 'asc', 'cmd');
        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode('<br />', $errors));
        }

        // Set the submenu
        JScheduleHelper::addSubmenu('Imports');

        // Set the toolbar and number of found items
        $this->addToolBar();

        // Display the template
        parent::display($tpl);

        // Set the document title
        $this->setDocumentTitle(Text::_('COM_JSCHEDULE_IMPORTS_TITLE'));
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
        $title = Text::_('COM_JSCHEDULE_IMPORTS_TITLE');
        // if ($this->pagination->total) {
        //     $title .= "<span style='font-size: 0.5em; vertical-align: middle;'> (" . $this->pagination->total . ")</span>";
        // }

        ToolbarHelper::title($title);
        /** @var Toolbar $toolbar */
        $toolbar = Toolbar::getInstance();

        if ($this->canDo->get('core.create')) {
            $toolbar->addNew('import.add');
        }
        // Options button.
        if ($this->canDo->get('core.admin')) {
            ToolbarHelper::preferences('com_jschedule');
        }
    }
}
