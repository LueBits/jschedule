<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\View\Hints;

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
use Lenne\Component\JSchedule\Administrator\Helper\TitleTrait;
use Lenne\Component\JSchedule\Administrator\Model\HintsModel;

/**
 * Main Hints View
 *
 * @since  0.0.1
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
     * Display the Hints view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // Get application
        $app = Factory::getApplication();
        $context = "jschedule.list.admin.hint";

        // Set the document title
        $this->setDefaultTitle('COM_JSCHEDULE_HINTS_TITLE');

        // Get data from the model
        /** @var HintsModel $model */
        $model               = $this->getModel();
        $this->items         = $model->getItems();
        $this->state         = $model->getState();
        $this->pagination    = $model->getPagination();
        $this->filterForm    = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        $this->sortDirection    = $this->state->get('list.direction');
        $this->sortColumn       = $this->state->get('list.ordering');
        // TODO: Check if these are correct
        $this->filter_order     = $app->getUserStateFromRequest($context . 'filter_order', 'filter_order', 'date', 'cmd');
        $this->filter_order_Dir = $app->getUserStateFromRequest($context . 'filter_order_Dir', 'filter_order_Dir', 'asc', 'cmd');

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new \Exception(implode('<br />', $errors));
        }

        // Set the submenu
        JScheduleHelper::addSubmenu('hints');

        // Set the toolbar and number of found items
        $this->addToolBar();

        // Display the template
        parent::display($tpl);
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
        $title = Text::_('COM_JSCHEDULE_HINTS_TITLE');
        if ($this->pagination->total) {
            $title .= "<span style='font-size: 0.5em; vertical-align: middle;'> (" . $this->pagination->total . ")</span>";
        }

        ToolbarHelper::title($title);
        /** @var Toolbar $toolbar */
        $toolbar = Toolbar::getInstance();

        if ($this->canDo->get('core.create')) {
            $toolbar->addNew('hint.add');
        }
        if ($this->canDo->get('core.edit')) {
            $toolbar->edit('hint.edit');
        }
        if ($this->canDo->get('core.delete')) {
            $toolbar->delete('hints.delete');
        }
    }
}
