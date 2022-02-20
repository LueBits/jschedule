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
 * JSchedule Model
 *
 * @since  0.0.1
 */
class JScheduleModelJSchedule extends JModelItem
{
    /**
     * @var array schedules
     */
    protected $schedules;

    /**
     * Method to get a table object, load it if necessary.
     *
     * @param   string  $type    The table name. Optional.
     * @param   string  $prefix  The class prefix. Optional.
     * @param   array   $config  Configuration array for model. Optional.
     *
     * @return  JTable  A JTable object
     *
     * @since   1.6
     */
    public function getTable($type = 'JSchedule', $prefix = 'JScheduleTable', $config = array())
    {
        return JTable::getInstance($type, $prefix, $config);
    }

    /**
     * Get the hint from the day
     *
     * @return  string        
     */
    public function getHint($dateStr = null): string
    {
        $dateStr = $dateStr ?: date("Y-m-d");
        $date = new DateTime($dateStr);
        if (JDEBUG) {
            JLog::add("date: " . $date->format('Y-m-d'), JLog::DEBUG);
        }
        // Create a new query object.
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('hints')));
        $query->from($db->quoteName('#__js_hints'));
        $query->where($db->quoteName('published') . ' = 1');
        $query->where($db->quoteName('date') . ' = ' . $db->quote($date->format('Y-m-d')));
        $db->setQuery($query);
        $result = $db->loadResult();
        return is_null($result) ? "" : $result;
    }

    public function getSchedule($dateStr = null): array
    {
        $dateStr = $dateStr ?: date("Y-m-d");
        $date = new DateTime($dateStr);
        if (JDEBUG) {
            JLog::add("date: " . $date->format('Y-m-d'), JLog::DEBUG);
        }
        // Create a new query object.
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('important', 'teacher_token', 'teacher_long', 'substitute_token', 'substitute_long', 'hour', 'block', 'lesson_token', 'lesson_long', 'class_token', 'class_long', 'hints', 'room_token', 'room_long', 'date')));
        $query->from($db->quoteName('#__js_schedules'));
        $query->where($db->quoteName('published') . ' = 1');
        $query->where($db->quoteName('date') . ' = ' . $db->quote($date->format('Y-m-d')));
        $query->order('class_token ASC,hour ASC,teacher_token ASC,lesson_token ASC,substitute_token ASC,room_token ASC');
        $db->setQuery($query);
        $schedule = $db->loadObjectList();
        return $schedule ? $this->compactSchedule($schedule) : array();
    }

    /**
     * filters out items with same bock number and same data. So only one line per block is left.
     * @param   object list of schedule
     * @return  object list of schedule
     */
    private function compactSchedule(array &$schedule): array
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

    private function compact(object &$a, object &$b)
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

    private function equals(object &$a, object &$b): bool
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
