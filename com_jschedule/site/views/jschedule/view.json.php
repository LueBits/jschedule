<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_HelloWorld
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * HTML View class for the HelloWorld Component
 *
 * @since  0.0.2
 */ // Componentname-View-Viewname
class JScheduleViewJSchedule extends JViewLegacy
{
    /**
     * Returns the schedule in JSON format.
     */
    function display($tpl = null)
    {
        $input = JFactory::getApplication()->input;
        $selectedDate = $input->get('date', null, 'string');
        $model = $this->getModel();
        if ($selectedDate) {
            $records = $model->getSchedule($selectedDate);            
            $this->enableCssClasses($records);
            if ($records) {
                echo new JResponseJson($records);
            } else {
                echo new JResponseJson(null, JText::_('COM_HELLOWORLD_ERROR_NO_RECORDS'), true);
            }
        } else {
            $records = array();
            echo new JResponseJson(null, JText::_('COM_HELLOWORLD_ERROR_NO_MAP_BOUNDS'), true);
        }
    }

    function enableCssClasses(&$records) {
        foreach ($records as &$row) {
            $row->important = $row->important ? "new" : "";
        }
    }
}
