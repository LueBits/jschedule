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

require_once('MustacheFactory.php');

/**
 * HTML View class for the JSchedule Component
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
        $app = JFactory::getApplication();
        $input = $app->input;
        $selectedDate = $input->get('date', null, 'string');
        $model = $this->getModel();
        if ($selectedDate) {
            $hint       = $model->getHint($selectedDate);
            $records    = $model->getSchedule($selectedDate);
            MustacheFactory::enableCssClasses($records);
            $data   = array('hint' => $hint, 'schedule' => $records);
            echo new JResponseJson($data);
        } else {
            $app->enqueueMessage('No date given');
            $records = array();
            echo new JResponseJson(null, JText::_('COM_JSCHEDULE_ERROR_NO_MAP_BOUNDS'), true);
        }
    }
}
