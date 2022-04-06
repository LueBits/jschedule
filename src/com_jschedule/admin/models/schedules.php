<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedules
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * HelloWorldList Model
 *
 * @since  0.0.1
 */
class JScheduleModelSchedules extends JModelList
{
    /**
     * Constructor.
     *
     * @param   array  $config  An optional associative array of configuration settings.
     *
     * @see     JController
     * @since   1.6
     */
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id',
                'date',
                'important',
                'teacher_token',
                'teacher_surname',
                'sub_teacher_token',
                'sub_teacher_surname',
                'hour', 
                'block',
                'subject_token',
                'class_token',
                'room_token',
                'hints',
                'changed_at',
                'published'
            );
        }

        parent::__construct($config);
    }

    protected function populateState($ordering = null, $direction = null)
    {
        parent::populateState('date', 'ASC');
    }

    /**
     * Method to build an SQL query to load the list data.
     *
     * @return      string  An SQL query
     */
    protected function getListQuery()
    {
        // Initialize variables.
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);

        // Create the base select statement.
        $query->select('*')
              ->from($db->quoteName('#__js_schedules'));

        // Filter by published state
        $published = $this->getState('filter.published');

        if (is_numeric($published)) {
            $query->where('published = ' . (int) $published);
        } elseif ($published === '') {
            $query->where('(published IN (0, 1))');
        }

        // Filter: like / search
        $search = $this->getState('filter.search');

        if (!empty($search)) {
            $like = $db->quote('%' . $search . '%');
            $query->extendWhere('AND', 
                        array(
                            'teacher_token LIKE ' . $like,
                            'teacher_surname LIKE ' . $like,
                            'sub_teacher_token LIKE ' . $like,
                            'sub_teacher_surname LIKE ' . $like,
                            'subject_token LIKE ' . $like,
                            'class_token LIKE ' . $like, 
                            'room_token LIKE ' . $like),
                        'OR');
        }

        // Add the list ordering clause.
        $orderCol    = $this->state->get('list.ordering', 'date');
        $orderDirn   = $this->state->get('list.direction', 'asc');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }
}
