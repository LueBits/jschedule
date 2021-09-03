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
     * @var array messages
     */
    protected $messages;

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
    public function getTable($type = 'HelloWorld', $prefix = 'JScheduleTable', $config = array())
    {
        return JTable::getInstance($type, $prefix, $config);
    }

    /**
     * Get the message
     *
     * @return  string        Fetched String from Table for relevant Id
     */
    public function getMsg($id = 1)
    {
        if (!is_array($this->messages)) {
            $this->messages = array();
        }

        if (!isset($this->messages[$id])) {
            // Request the selected id
            $jinput = JFactory::getApplication()->input;
            $id     = $jinput->get('id', 1, 'INT');

            // Get a TableHelloWorld instance
            $table = $this->getTable();

            // Load the message
            $table->load($id);

            // Assign the message
            $this->messages[$id] = $table->greeting;
        }

        return $this->messages[$id];
    }

    public function getSchedule()
    {
        // Create a new query object.		
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('important','teacher_token','teacher_long','substitute_token','substitute_long','hour','block','lesson_token','lesson_long','class_token','class_long','hints','room_token','room_long','date')));
        $query->from($db->quoteName('#__js_schedule_read_model'));
        //$query->where($db->quoteName('profile_key') . ' LIKE ' . $db->quote('custom.%'));
        $query->order('date,hour ASC');
        $db->setQuery($query);
        $schedule = $db->loadObjectList();
        //var_dump($schedule);
        return $schedule;
    }
}
