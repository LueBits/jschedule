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
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    function display($tpl = null)
    {
        // Assign data to the view
        $this->title = $this->get('Msg');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JLog::add(implode('<br />', $errors),
                JLog::WARNING,
                'jerror'
            );

            return false;
        }

        $this->schedule = compactSchedule($this->get('Schedule'));

        $document = JFactory::getDocument();

        $options = array("version" => "auto");
        $document->addStyleSheet(JURI::root() ."components/com_jschedule/css/jschedule.css", $options);

        // Display the view
        parent::display($tpl);
    }

    /**
     * filters out items with same bock number and same data. So only one line per block is left.
     * @param   object list of schedule
     * @return  object list of schedule
     */
    private function compactSchedule($schedule) 
    {
        return $schedule;
    }
}
