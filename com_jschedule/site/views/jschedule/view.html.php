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
        JLog::add('display..', JLog::DEBUG, __CLASS__);
        // Assign data to the view
        $this->title = $this->get('Msg');
        
        $this->schedule = $this->compactSchedule($this->get('Schedule'));

        // Adding CSS files
        $document = JFactory::getDocument();
        $options = array("version" => "auto");
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/jschedule.css", $options);
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/custom.css", $options);

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JLog::add(implode('<br />', $errors), JLog::WARNING, __CLASS__);

            return false;
        }
        // Display the view
        parent::display($tpl);
        JLog::add('display..done', JLog::DEBUG, __CLASS__);
    }

    /**
     * filters out items with same bock number and same data. So only one line per block is left.
     * @param   object list of schedule
     * @return  object list of schedule
     */
    private function compactSchedule($schedule)
    {
        assert($schedule);

        $max = count($schedule);
        if ($max == 1) {
            return $schedule;
        }
        $result = array();
        $i = 0;
        while ($i < $max) {
            $a = $schedule[$i];
            array_push($result, $a);
            for ($k = $i + 1; $k < $max; $k++) {
                $b = $schedule[$k];
                if ($this->equals($a, $b)) {
                    $this->compact($a, $b);
                    $i++;
                } else {
                    break;
                }
            }
            $i++;
        }
        return $result;
    }

    private function compact($a, $b)
    {
        assert($a);
        assert($b);
        $delimiter = "/";
        $a->important = $a->important || $b->important;
        $a->hints .= $b->hints;
        $a->hour .= $delimiter . $b->hour;
        $parts = explode($delimiter, $a->block);
        if (end($parts) != $b->block) {
            $a->block .= $delimiter . $b->block;
        }
    }

    private function equals($a, $b): bool
    {
        assert($a);
        assert($b);

        $result = true;
        if (
            $a->date != $b->date ||
            $a->teacher_token != $b->teacher_token ||
            $a->substitute_token != $b->substitute_token ||
            $a->lesson_token != $b->lesson_token ||
            $a->class_token != $b->class_token ||
            $a->room_token != $b->room_token
        ) {
            $result = false;
        }

        return $result;
    }
}
