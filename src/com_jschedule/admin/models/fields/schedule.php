<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

JFormHelper::loadFieldClass('list');

/**
 * JSchedule Form Field class for the JSchedule component
 *
 * @since  0.0.1
 */
class JFormFieldSchedule extends JFormFieldList
{
    /**
     * The field type.
     *
     * @var         string
     */
    protected $type = 'Schedule';

    /**
     * Method to get a list of options for a list input.
     *
     * @return  array  An array of JHtml options.
     */
    protected function getOptions()
    {
        $db    = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query->select('id,date,important,teacher_token,teacher_surname,sub_teacher_token,sub_teacher_surname,hour,block,lesson_token,lesson_long,class_token,class_long,hints,room_token,room_long');
        $query->from('#__js_schedules');
        $db->setQuery($query);
        $schedules = $db->loadObjectList();
        $options  = array();

        if ($schedules) {
            foreach ($schedules as $schedule) {
                $options[] = JHtml::_('select.option', $schedule->id, $schedule->important, $schedule->teacher_token, $schedule->teacher_surname, $schedule->sub_teacher_token, $schedule->sub_teacher_surname, $schedule->hour, $schedule->block, $schedule->lesson_token, $schedule->lesson_long, $schedule->class_token, $schedule->class_long, $schedule->hints, $schedule->room_token, $schedule->room_long, $schedule->date);
            }
        }

        $options = array_merge(parent::getOptions(), $options);

        return $options;
    }
}
