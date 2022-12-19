<?php
    
/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('bootstrap.modal');
/**
 * Schedules View
 *
 * @since  0.0.1
 */
class JScheduleViewManagement extends HtmlView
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

        // Get data from the model
        $this->delDateMax = date_create()->format("Y-m-d");

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule');

        // Check for errors.
        // if (count($errors = $this->get('Errors'))) {
        //     JError::raiseError(500, implode('<br />', $errors));

        //     return false;
        // }

        // Set the submenu
        JScheduleHelper::addSubmenu('manage');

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
        $title = Text::_('COM_JSCHEDULE_MANAGEMENT');

        ToolbarHelper::title($title);

        ToolbarHelper::modal('uploadModal', 'icon-upload', Text::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_UNTIS'));
        if ($this->canDo->get('core.delete')) {
            ToolbarHelper::modal('cleanupModal', 'icon-trash', Text::_('COM_JSCHEDULE_SCHEDULES_DELETE_OLD'));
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
        $document->setTitle(Text::_('COM_JSCHEDULE_MANAGEMENT'));
        $options = array("version" => "auto");
        Text::script('COM_JSCHEDULE_SCHEDULES_UPLOAD_WRONG_FILE_TYPE');
        $document->addStyleSheet(Uri::root() . "administrator/components/com_jschedule/css/jschedule.css", $options);
        $document->AddScript(Uri::root() . "administrator/components/com_jschedule/js/scripts.js", $options);
    }
}
