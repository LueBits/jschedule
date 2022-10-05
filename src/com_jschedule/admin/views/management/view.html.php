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

JHtml::_('bootstrap.modal');
/**
 * Schedules View
 *
 * @since  0.0.1
 */
class JScheduleViewManagement extends JViewLegacy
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
        $app = JFactory::getApplication();

        // Get data from the model
        $this->delDateMax = date_create()->format("Y-m-d");

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = JHelperContent::getActions('com_jschedule');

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
        $title = JText::_('COM_JSCHEDULE_MANAGEMENT');

        JToolBarHelper::title($title);

        JToolbarHelper::modal('uploadModal', 'icon-upload', JText::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_UNTIS'));
        if ($this->canDo->get('core.delete')) {
            JToolbarHelper::modal('cleanupModal', 'icon-trash', JText::_('COM_JSCHEDULE_SCHEDULES_DELETE_OLD'));
        }
        // Options button.
        if ($this->canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_jschedule');
        }
    }

    /**
     * Method to set up the document properties
     *
     * @return void
     */
    protected function setDocument()
    {
        $document = JFactory::getDocument();
        $document->setTitle(JText::_('COM_JSCHEDULE_MANAGEMENT'));
    }
}
