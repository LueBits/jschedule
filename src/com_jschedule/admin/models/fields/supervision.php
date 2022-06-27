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
        $query->select('id,date,hints');
        $query->from('#__js_supervisions');
        $db->setQuery((string) $query);
        $hints = $db->loadObjectList();
        $options  = array();

        if ($hints) {
            foreach ($hints as $hint) {
                $options[] = JHtml::_('select.option', $hint->id, $hint->date, $hint->hints);
            }
        }

        $options = array_merge(parent::getOptions(), $options);

        return $options;
    }
}
