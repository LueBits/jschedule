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
class JFormFieldSupervision extends JFormFieldList
{
    /**
     * The field type.
     *
     * @var         string
     */
    protected $type = 'Supervision';

    /**
     * Method to get a list of options for a list input.
     *
     * @return  array  An array of JHtml options.
     */
    protected function getOptions()
    {
        $db    = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query->select('id,date,teacher_token,teacher_surname,sub_teacher_token,sub_teacher_surname,hour,hour_label,corridor_token,corridor_long');
        $query->from('#__js_supervisions');
        $db->setQuery((string) $query);
        $visions = $db->loadObjectList();
        $options  = array();

        if ($visions) {
            foreach ($visions as $vision) {
                $options[] = JHtml::_('select.option', 
                    $vision->id, 
                    $vision->date, 
                    $vision->teacher_token,
                    $vision->teacher_surname,
                    $vision->sub_teacher_token,
                    $vision->sub_teacher_surname,
                    $vision->hour,
                    $vision->hour_label,
                    $vision->corridor_token,
                    $vision->corridor_long);
            }
        }

        $options = array_merge(parent::getOptions(), $options);

        return $options;
    }
}
