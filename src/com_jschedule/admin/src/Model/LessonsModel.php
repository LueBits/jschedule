<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\QueryInterface;
use Joomla\Registry\Registry;

final class LessonsModel extends ListModel
{
    protected $context = 'com_jschedule.lessons';

    public function __construct(array $config = [])
    {
        $config['filter_fields'] = array(
            'id',
            'identity',
            'date_period',
            'date',
            'period',
            'important',
            'class_name',
            'teacher_name',
            'sub_teacher_name',
            'room_name',
            'sub_room_name',
            'subject_name',
            'sub_subject_name',
            'published',
            'class_id',
            'teacher_id',
            'sub_teacher_id'
        );
        parent::__construct($config);
    }

    /**
     * Default State Initialisierung
     */
    protected function populateState($ordering = 'l.date', $direction = 'ASC'): void
    {
        $app = \Joomla\CMS\Factory::getApplication();

        $date = $app->getUserStateFromRequest(
            $this->context . '.filter.date',
            'filter_date',
            null,
            'string'
        );

        $classId = $app->getUserStateFromRequest(
            $this->context . '.filter.class_id',
            'filter_class_id',
            null,
            'int'
        );

        $teacherId = $app->getUserStateFromRequest(
            $this->context . '.filter.teacher_id',
            'filter_teacher_id',
            null,
            'int'
        );

        $this->setState('filter.date', $date);
        $this->setState('filter.class_id', $classId);
        $this->setState('filter.teacher_id', $teacherId);

        parent::populateState($ordering, $direction);
    }

    /**
     * SQL Query Builder
     */
    protected function getListQuery(): QueryInterface
    {
        $db = $this->getDatabase();
        $query = $db->createQuery();

        $query
            ->select([
                'l.*',
                'c.short_name AS class_name',
                'c.long_name AS class_long',
                't.short_name AS teacher_name',
                't.first_name AS teacher_firstname',
                't.last_name AS teacher_lastname',
                'st.short_name AS sub_teacher_name',
                'st.first_name AS sub_teacher_firstname',
                'st.last_name AS sub_teacher_lastname',
                'r.short_name AS room_name',
                'r.long_name AS room_longname',
                'sr.short_name AS sub_room_name',
                'sr.long_name AS sub_room_longname',
                's.short_name AS subject_name',
                's.long_name AS subject_longname',
                'ss.short_name AS sub_subject_name',
                'ss.long_name AS sub_subject_longname',
            ])
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->leftJoin($db->quoteName('#__jschedule_teachers', 't') . ' ON t.id = l.teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_teachers', 'st') . ' ON st.id = l.sub_teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_rooms', 'r') . ' ON r.id = l.room_id')
            ->leftJoin($db->quoteName('#__jschedule_rooms', 'sr') . ' ON sr.id = l.sub_room_id')
            ->leftJoin($db->quoteName('#__jschedule_classes', 'c') . ' ON c.id = l.class_id')
            ->leftJoin($db->quoteName('#__jschedule_subjects', 's') . ' ON s.id = l.subject_id')
            ->leftJoin($db->quoteName('#__jschedule_subjects', 'ss') . ' ON ss.id = l.sub_subject_id');

        // 🔍 Filter: Date
        if ($date = $this->getState('filter.date')) {
            $query->where('l.date = ' . $db->quote($date));
        }

        // 🔍 Filter: Class
        if ($classId = $this->getState('filter.class_id')) {
            $query->where('l.class_id = ' . (int) $classId);
        }

        // 🔍 Filter: Teacher (normal)
        if ($teacherId = $this->getState('filter.teacher_id')) {
            $query->where(
                '(l.teacher_id = ' . (int) $teacherId .
                    ' OR l.sub_teacher_id = ' . (int) $teacherId . ')'
            );
        }

        // 🔍 Filter: Teacher (substitution)
        if ($teacherId = $this->getState('filter.sub_teacher_id')) {
            $query->where('l.sub_teacher_id = ' . (int) $teacherId);
        }

        // Ordering
        $orderCol = $this->state->get('list.ordering', 'l.date');
        $orderDir = $this->state->get('list.direction', 'ASC');
        if ($orderCol === 'date_period') {
            $query->order($db->escape('date ' . $orderDir . ', period ASC'));
        } else {
            $query->order($db->escape($orderCol . ' ' . $orderDir));
        }

        return $query;
    }
}
