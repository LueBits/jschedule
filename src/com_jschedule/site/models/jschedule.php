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
class JScheduleModelJSchedule extends JModelList //JModelItem
{
    /**
     * @var array schedules
     */
    protected $schedules;

    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'important',
                'teacher_surname',
                'sub_teacher_surname',
                'hour',
                'sub_subject_token',
                'class_token',
                'sub_room_token',
                'hints'
            );
        }
        parent::__construct($config);
    }

    public function getNextScheduleDate(\DateTime $dt): \DateTime
    {
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select($db->quoteName(array('date')));
        $query->from($db->quoteName('#__js_schedules'));
        $query->where($db->quoteName('date') . ' > ' . $db->quote(date_format($dt, "Y-m-d")));
        $query->order('date ASC');
        $query->setLimit(1, 0);
        $db->setQuery($query);
        $row = $db->loadRow();
        if (is_null($row)) {
            return $this->getNextWorkDay($dt);
        }
        return date_create($row[0]);
    }

    private function getNextWorkDay(\DateTime $dt): \DateTime
    {
        $result = $dt;
        do {
            $result->add(new DateInterval('P1D'));
        } while ($this->isWeekend($result) || $this->isPublicHoliday($result));
        return $result;
    }

    private function isWeekend(\DateTime $dt): bool
    {
        $weekday = $dt->format('N'); //1=Monday, 7=Sunday
        return $weekday > 5;
    }

    private function isPublicHoliday(\DateTime $dt): bool
    {
        $result = false;
        $short = $dt->format('d.m');
        $result = $short == '01.01';
        $result |= ($short == '01.05');
        $result |= ($short == '03.10');
        $result |= ($short == '31.10');
        $result |= ($short == '25.12');
        $result |= ($short == '26.12');
        if ($result) {
            return true;
        }
        $year = $dt->format('Y');
        $st = easter_date($year);
        $easter = new \DateTime("@$st");
        if ($dt < $easter) {
            return false;
        }

        $days = $dt->diff($easter)->days;
        $result = ($days == -2);    // Karfreitag
        $result |= ($days == 1);    // Ostermontag
        $result |= ($days == 50);   // Pfingstmontag
        return $result;
    }

    protected function populateState($ordering = null, $direction = null)
    {
        parent::populateState('hour', 'ASC');
    }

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

    public function getItems()
    {
        $this->setState('list.limit', 10000);   // prevent for useless pagination logic
        $items = parent::getItems();
        $items = $items ? $this->compactSchedule($items) : array();

        return $this->orderSchedule($items);
    }

    protected function getListQuery()
    {
        $app = JFactory::getApplication();
        $date_str = $this->getState('list.date', null);
        if (!$date_str) {
            $app->enqueueMessage('No date given.');
            return false;
        }

        $date = date_create($date_str);
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select($db->quoteName(array('important', 'teacher_token', 'teacher_surname', 'sub_teacher_token', 'sub_teacher_surname', 'hour', 'block', 'subject_token', 'subject_long', 'sub_subject_token', 'sub_subject_long', 'class_token', 'class_long', 'hints', 'sub_room_token', 'sub_room_long', 'date')));
        $query->from($db->quoteName('#__js_schedules'));
        $query->where($db->quoteName('published') . ' = 1');
        $query->where($db->quoteName('date') . ' = ' . $db->quote(date_format($date, "Y-m-d")));
        $query->order('teacher_token ASC,hour ASC,class_token ASC,subject_token ASC,sub_teacher_token ASC,room_token ASC');

        return $query;
    }

    public function getLastChangeDate($dateStr = null): string
    {
        $dateStr = $dateStr ?: $this->getState('list.date', date("Y-m-d"));
        // Create a new query object.
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);

        $query->select('MAX(' . $db->quoteName('changed_at') . ') AS last_change');
        $query->from($db->quoteName('#__js_schedules'));
        $query->where($db->quoteName('published') . ' = 1');
        $query->where($db->quoteName('date') . ' = ' . $db->quote($dateStr));
        $db->setQuery($query);
        $result = $db->loadResult();
        return is_null($result) ? "" : $result;
    }

    /**
     * Get the hint from the day
     *
     * @return  string        
     */
    public function getHint($dateStr = null): string
    {
        $dateStr = $dateStr ?: $this->getState('list.date', date("Y-m-d"));
        // Create a new query object.
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('hints')));
        $query->from($db->quoteName('#__js_hints'));
        $query->where($db->quoteName('published') . ' = 1');
        $query->where($db->quoteName('date') . ' = ' . $db->quote($dateStr));
        $db->setQuery($query);
        $result = $db->loadResult();
        return is_null($result) ? "" : $result;
    }

    private function mapSortColumn(string $column): string
    {
        $result = '';
        switch ($column) {
            case 'class':
                $result = 'class_token';
                break;
            case 'important':
                $result = 'important';
                break;
            case 'lesson':
                $result = 'sub_subject_token';
                break;
            case 'substitute':
                $result = 'sub_teacher_surname';
                break;
            case 'room':
                $result =  'sub_room_token';
                break;
            case 'teacher':
                $result =  'teacher_surname';
                break;
            default:
                $result =  'block';
                break;
        }
        return $result;
    }

    private function orderSchedule(array &$schedule): array
    {
        // getting the sort criteria
        $dir = $this->getState('list.direction', 'ASC');
        $column = $this->getState('list.ordering', 'hour');

        // getting sort column as array
        $sort1 = $this->mapSortColumn($column);
        $sort2 = 'block';
        if ($sort1 == 'block') {
            $sort2 = 'teacher_token';
        }
        $value = array_column($schedule, $sort1);
        $block = array_column($schedule, $sort2);
        if (strtolower($dir) == 'asc') {
            array_multisort($value, SORT_ASC, $block, SORT_ASC, $schedule);
        } else {
            array_multisort($value, SORT_DESC, $block, SORT_ASC, $schedule);
        }

        return $schedule;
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
            $a = &$schedule[$i];
            array_push($result, $a);
            for ($k = $i + 1; $k < $max; $k++) {
                $b = &$schedule[$k];
                if ($this->equalsTeacher($a, $b)) {
                    $this->compactTeacher($a, $b);
                    $i++;
                } elseif ($this->equalsBlock($a, $b)) {
                    $this->compactBlock($a, $b);
                    $i++;
                } else {
                    break;
                }
            }
            $i++;
        }
        return $result;
    }

    private function compactBlock(object &$a, object &$b): void
    {
        assert($a);
        assert($b);
        $delimiter = "/";
        $a->important = $a->important || $b->important;
        $a->hints .= $b->hints;
        if (!strpos($a->hour, $b->hour)) {
            $a->hour .= $delimiter . $b->hour;
        }
        $parts = explode($delimiter, $a->block);
        if (end($parts) != $b->block) {
            $a->block .= $delimiter . $b->block;
        }
    }

    private function equalsBlock(object &$a, object &$b): bool
    {
        assert($a);
        assert($b);
        return ($a->date === $b->date &&
            $a->block === $b->block &&
            $a->teacher_token === $b->teacher_token
        );
    }

    private function compactTeacher(object &$a, object &$b): void
    {
        assert($a);
        assert($b);
        $a->important = $a->important || $b->important;
        $a->hints .= $b->hints;
        $a->class_token = $this->getCompactedClass($a->class_token, $b->class_token);
        $a->class_long = $this->getCompactedClass($a->class_long, $b->class_long);
    }

    private function getCompactedClass(string $class_a, string $class_b): string
    {
        $result = '';
        for ($i = 0; $i < min(strlen($class_a), strlen($class_b)); ++$i) {
            if ($class_a[$i] === $class_b[$i]) {
                $result .= $class_a[$i];
            }
        }
        $result = rtrim($result, '/');
        $result = rtrim($result, '\\');
        $result = rtrim($result, '_');
        $result = rtrim($result, '-');
        return $result;
    }

    private function equalsTeacher(object &$a, object &$b): bool
    {
        assert($a);
        assert($b);
        return ($a->date === $b->date &&
            $a->hour === $b->hour &&
            $a->teacher_token === $b->teacher_token);
    }
}
