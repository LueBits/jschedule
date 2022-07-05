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

use Joomla\CMS\Date\Date;
use Joomla\CMS\Factory;

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelHint extends JModelAdmin
{
    private const TABLE_NAME = '#__js_hints';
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
    public function getTable($type = 'Hint', $prefix = 'JScheduleTable', $config = array())
    {
        return JTable::getInstance($type, $prefix, $config);
    }

    /**
     * Method to get the record form.
     *
     * @param   array    $data      Data for the form.
     * @param   boolean  $loadData  True if the form is to load its own data (default case), false if not.
     *
     * @return  mixed    A JForm object on success, false on failure
     *
     * @since   1.6
     */
    public function getForm($data = array(), $loadData = true)
    {
        // Get the form.
        $form = $this->loadForm(
            'com_jschedule.hint',
            'hint',
            array(
                'control' => 'jform',
                'load_data' => $loadData
            )
        );

        if (empty($form)) {
            return false;
        }

        return $form;
    }

    /**
     * Method to get the data that should be injected in the form.
     *
     * @return  mixed  The data for the form.
     *
     * @since   1.6
     */
    protected function loadFormData()
    {
        // Check the session for previously entered form data.
        $data = JFactory::getApplication()->getUserState(
            'com_schedule.edit.hint.data',
            array()
        );

        if (empty($data)) {
            $data = $this->getItem();
        }
        
        if ($data->id == 0) {
            $data->date = date('Y-m-d');
            $data->published = "1";
        }

        return $data;
    }

    /**
     * Prepare and sanitise the table prior to saving.
     *
     * @param   JTable  $table  A JTable object.
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function prepareTable($table)
    {
        // fix UTC-bug
        $timezone = Factory::getUser()->getTimezone();
        $date = new Date($table->date);
        $date->setTimezone($timezone);        
        $table->date = $date->toSQL(true);
        $table->changed_at = null;
    }

    /**
     * Method to validate the form data.
     *
     * @param   JForm   $form   The form to validate against.
     * @param   array   $data   The data to validate.
     * @param   string  $group  The name of the field group to validate.
     *
     * @return  array|boolean  Array of filtered data if valid, false otherwise.
     *
     * @see     JFormRule
     * @see     JFilterInput
     * @since   3.9.25
     */
    public function validate($form, $data, $group = null)
    {
        if ($data['id'] == 0) {
            $date = date_create($data['date']);
            // check whether the das is already in use
            $db = $this->getDbo();
            $query = $db->getQuery(true);
            $query->select(array('id'))
                ->from($db->quoteName(self::TABLE_NAME))
                ->where($db->quoteName('date') . " = '" . date_format($date, "Y-m-d") . "'");

            $db->setQuery($query);
            $result = $db->loadResult();
            if (!is_null($result)) {
                return false;
            }
        }

        return parent::validate($form, $data, $group);
    }
}
