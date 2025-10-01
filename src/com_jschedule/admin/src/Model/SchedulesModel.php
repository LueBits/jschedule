<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedules
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Model;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

/**
 * SchedulesModel Model
 *
 * @since  0.0.1
 */
class SchedulesModel extends ListModel
{
    private const TABLE_NAME = '#__js_schedules';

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
                'published'
            );
        }

        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     *
     * This method should only be called once per instantiation and is designed
     * to be called on the first call to the getState() method unless the model
     * configuration flag to ignore the request is set.
     *
     * Note. Calling getState in this method will result in recursion.
     *
     * @param   string  $ordering   An optional ordering field.
     * @param   string  $direction  An optional direction (asc|desc).
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function populateState($ordering = null, $direction = null)
    {
        // Holen der Anwendung
        $app = Factory::getApplication('administrator');
        $input = $app->input;

        // --- Filter: Date ---
        $defaultDate = ''; // z.B. date('Y-m-d') falls Standardheutiges Datum
        $date = $input->getString('filter_date', $defaultDate);
        $this->setState('filter.date', $date);

        // --- Filter: Teacher ---
        $defaultTeacher = '';
        $teacher = $input->getString('filter_teacher', $defaultTeacher);
        $this->setState('filter.teacher', $teacher);

        // --- Filter: Sub Teacher ---
        $defaultSubTeacher = '';
        $subTeacher = $input->getString('filter_sub_teacher', $defaultSubTeacher);
        $this->setState('filter.sub_teacher', $subTeacher);

        // --- List state information ---
        // Fallback: falls $ordering und $direction übergeben wurden, diese nutzen
        $ordering  = $ordering  ?? 'hour';
        $direction = $direction ?? 'ASC';
        parent::populateState($ordering, $direction);
    }

    /**
     * Method to build an SQL query to load the list data.
     *
     * @return      string  An SQL query
     */
    protected function getListQuery()
    {
        // Initialize variables.
        $db    = $this->getDatabase();
        $query = $db->getQuery(true);

        // Create the base select statement.
        $query->select('*')
            ->from($db->quoteName(SchedulesModel::TABLE_NAME));

        // Filter by published state
        $published = $this->getState('filter.published');

        if (is_numeric($published)) {
            $query->where('published = ' . (int) $published);
        } elseif ($published === '') {
            $query->where('(published IN (0, 1))');
        }

        // Filter by date
        $date = $this->getState('filter.date');
        if (preg_match('/(\d{1,2})\D(\d{1,2})\D(\d{4})/', $date, $match)) {
            $date = "{$match[3]}-{$match[2]}-{$match[1]}";
        }
        if (strtotime($date)) {
            $query->extendWhere('AND', array('date = ' . $db->quote($date)));
        }

        // Filter by teacher token
        $teacher = $this->getState('filter.teacher');
        if (!is_null($teacher) && $teacher !== '') {
            $query->extendWhere('AND', array('teacher_token = ' . $db->quote($teacher)));
        }

        // Filter by sub teacher token
        $teacher = $this->getState('filter.sub_teacher');
        if (!is_null($teacher) && $teacher !== '') {
            $query->extendWhere('AND', array('sub_teacher_token = ' . $db->quote($teacher)));
        }

        // Filter: like / search
        $search = $this->getState('filter.search');

        if (!empty($search)) {
            $like = $db->quote('%' . $search . '%');
            $query->extendWhere(
                'AND',
                array(
                    'teacher_token LIKE ' . $like,
                    'teacher_surname LIKE ' . $like,
                    'sub_teacher_token LIKE ' . $like,
                    'sub_teacher_surname LIKE ' . $like,
                    'subject_token LIKE ' . $like,
                    'class_token LIKE ' . $like,
                    'room_token LIKE ' . $like
                ),
                'OR'
            );
        }

        // Add the list ordering clause.
        $orderCol    = $this->getState('list.ordering', 'date');
        $orderDirn   = $this->getState('list.direction', 'asc');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }
}
