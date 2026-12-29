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

final class SupervisionsModel extends ListModel
{
    protected $context = 'com_jschedule.supervisions';

    public function __construct(array $config = [])
    {
        $config['filter_fields'] = array(
            'id',
            'identity',
            'date_period',
            'date',
            'period',
            'class_name',
            'teacher_name',
            'sub_teacher_name',
            'corridor_name',
            'published',
            'corridor_id',
            'teacher_id',
            'sub_teacher_id'
        );
        parent::__construct($config);
    }

    /**
     * Default State Initialisierung
     */
    protected function populateState($ordering = 'sv.date', $direction = 'ASC'): void
    {
        $app = \Joomla\CMS\Factory::getApplication();

        $date = $app->getUserStateFromRequest(
            $this->context . '.filter.date',
            'filter_date',
            null,
            'string'
        );

        $corridorId = $app->getUserStateFromRequest(
            $this->context . '.filter.corridor_id',
            'filter_corridor_id',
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
        $this->setState('filter.corridor_id', $corridorId);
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
                'sv.*',
                't.short_name AS teacher_name',
                't.first_name AS teacher_firstname',
                't.last_name AS teacher_lastname',
                'st.short_name AS sub_teacher_name',
                'st.first_name AS sub_teacher_firstname',
                'st.last_name AS sub_teacher_lastname',
                'c.short_name AS corridor_name',
                'c.long_name AS corridor_longname',
            ])
            ->from($db->quoteName('#__jschedule_supervisions', 'sv'))
            ->leftJoin($db->quoteName('#__jschedule_teachers', 't') . ' ON t.id = sv.teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_teachers', 'st') . ' ON st.id = sv.sub_teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_corridors', 'c') . ' ON c.id = sv.corridor_id');

        // 🔍 Filter: Date
        if ($date = $this->getState('filter.date')) {
            $query->where('sv.date = ' . $db->quote($date));
        }

        // 🔍 Filter: Class
        if ($corridorId = $this->getState('filter.corridor_id')) {
            $query->where('sv.corridor_id = ' . (int) $corridorId);
        }

        // 🔍 Filter: Teacher (both)
        if ($teacherId = $this->getState('filter.teacher_id')) {
            $query->where(
                '(sv.teacher_id = ' . (int) $teacherId .
                    ' OR sv.sub_teacher_id = ' . (int) $teacherId . ')'
            );
        }

        // Ordering
        $orderCol = $this->state->get('list.ordering', 'sv.date');
        $orderDir = $this->state->get('list.direction', 'ASC');
        if ($orderCol === 'date_period') {
            $query->order($db->escape('date ' . $orderDir . ', period ASC'));
        } else {
            $query->order($db->escape($orderCol . ' ' . $orderDir));
        }

        return $query;
    }
}
