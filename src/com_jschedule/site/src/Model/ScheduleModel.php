<?php

namespace Lenne\Component\JSchedule\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;

/**
 * @package     Joomla.Site
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2020 John Smith. All rights reserved.
 * @license     GNU General Public License version 3; see LICENSE
 */

/**
 * ScheduleModel
 * @since 0.0.5
 */
class ScheduleModel extends ListModel
{
    /**
     * @var array schedules
     */
    protected $schedules;

    private const SCHEDULES_TABLE_NAME = '#__js_schedules';
    private const HINTS_TABLE_NAME = '#__js_hints';
    private const SUPERVISIONS_TABLE_NAME = '#__js_supervisions';
    private const DEFAULT_ORDER = 'date asc';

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

    /**
     * Fetches the next day containing data (schedule, hints and supervision)
     */
    public function getNextScheduleDate(\DateTime $dt): \DateTime
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $schedule = $db->getQuery(true);
        $schedule->select($db->quoteName(array('date')));
        $schedule->from($db->quoteName(self::SCHEDULES_TABLE_NAME));
        $schedule->where($db->quoteName('date') . ' > ' . $db->quote(date_format($dt, "Y-m-d")));
        $schedule->order(self::DEFAULT_ORDER);
        $schedule->setLimit(1, 0);
        $hint = $db->getQuery(true);
        $hint->select($db->quoteName(array('date')));
        $hint->from($db->quoteName(self::HINTS_TABLE_NAME));
        $hint->where($db->quoteName('date') . ' > ' . $db->quote(date_format($dt, "Y-m-d")));
        $hint->order(self::DEFAULT_ORDER);
        $hint->setLimit(1, 0);
        $sv = $db->getQuery(true);
        $sv->select($db->quoteName(array('date')));
        $sv->from($db->quoteName(self::SUPERVISIONS_TABLE_NAME));
        $sv->where($db->quoteName('date') . ' > ' . $db->quote(date_format($dt, "Y-m-d")));
        $sv->order(self::DEFAULT_ORDER);
        $sv->setLimit(1, 0);
        $query = $schedule->unionAll($hint)->unionAll($sv);
        $query->order(self::DEFAULT_ORDER)->setLimit(1, 0);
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
            $result->add(new \DateInterval('P1D'));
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
        parent::populateState('class', 'asc');
        $this->setState('list.limit', 0);   // prevent for useless pagination logic
    }

    /**
     * Method to get a table object, load it if necessary.
     *
     * @param   string  $type    The table name. Optional.
     * @param   string  $prefix  The class prefix. Optional.
     * @param   array   $config  Configuration array for model. Optional.
     *
     * @return  Table  A Table object
     *
     * @since   1.6
     */
    public function getTable($type = 'JSchedule', $prefix = 'JScheduleTable', $config = array())
    {
        return parent::getTable($type, $prefix, $config);
    }

    protected function getStoreId($id = '')
    {
        // Add the list state to the store id.
        $id .= ':' . $this->getState('list.date');

        return md5($this->context . ':' . $id);
    }

    public function getItems(string $date = '', string $orderColumn = '', string $orderDir = '')
    {
        $jinput = Factory::getApplication()->input;
        $enabled = $jinput->get('sc_on', 0, 'int');
        if (!$enabled) {
            return array();
        }

        if (!$date) {
            $date = $this->getState('list.date');
        }
        if (!$orderColumn) {
            $orderColumn = $this->getState('list.ordering', 'hour');
        }
        if (!$orderDir) {
            $orderColumn = $this->getState('list.direction', 'asc');
        }

        // set params for Joomla classes
        $this->setState('list.date', $date);
        $this->setState('list.ordering', $orderColumn);
        $this->setState('list.direction', $orderColumn);
        $items = parent::getItems();
        $items = $items ? self::compactSchedule($items) : array();
        $result = self::orderSchedule($items, $orderColumn, $orderDir);
        $items = null;
        self::prettifySchedule($result);
        return $result;
    }

    protected function getListQuery()
    {
        $app = Factory::getApplication();
        $date_str = $this->getState('list.date', null);
        if (!$date_str) {
            $app->enqueueMessage(Text::_('COM_JSCHEDULE_ERROR_NO_DATE'));
            return false;
        }

        $date = date_create($date_str);
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);
        $query->select($db->quoteName(array('date', 'important', 'teacher_token', 'teacher_forename', 'teacher_surname', 'sub_teacher_token', 'sub_teacher_surname', 'sub_teacher_forename', 'hour', 'block', 'subject_token', 'subject_long', 'sub_subject_token', 'sub_subject_long', 'class_token', 'class_long', 'hints', 'room_token', 'sub_room_token', 'sub_room_long')))
            ->from($db->quoteName(self::SCHEDULES_TABLE_NAME))
            ->where($db->quoteName('published') . ' = 1')
            ->where($db->quoteName('date') . ' = ' . $db->quote(date_format($date, "Y-m-d")))
            ->order('teacher_token ASC,hour ASC,class_token ASC,subject_token ASC,sub_teacher_token ASC,room_token ASC');

        return $query;
    }

    public function getLastSupervisionChangeDate($dateStr = null): string
    {
        return $this->getLastChangeDate(self::SUPERVISIONS_TABLE_NAME, $dateStr);
    }

    public function getLastScheduleChangeDate($dateStr = null): string
    {
        return $this->getLastChangeDate(self::SCHEDULES_TABLE_NAME, $dateStr);
    }

    private function getLastChangeDate($table, $dateStr = null): string
    {
        $dateStr = $dateStr ?: $this->getState('list.date', date("Y-m-d"));
        // Create a new query object.
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);

        $query->select('MAX(' . $db->quoteName('changed_at') . ') AS last_change')
            ->from($db->quoteName($table))
            ->where($db->quoteName('published') . ' = 1')
            ->where($db->quoteName('date') . ' = ' . $db->quote($dateStr));
        $db->setQuery($query);
        $result = $db->loadResult();
        $query->clear();
        $query = null;
        unset($db);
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
        /** @var \Joomla\CMS\Application\CMSApplicationInterface $app */
        $app = Factory::getApplication();
        /** @var \Joomla\Database\DatabaseInterface $db */
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('hints')))
            ->from($db->quoteName(self::HINTS_TABLE_NAME))
            ->where($db->quoteName('published') . ' = 1')
            ->where($db->quoteName('date') . ' = ' . $db->quote($dateStr));

        $db->setQuery($query);

        // Build a cache ID for the resulting data object
        $cacheId = 'com_vapi.hintId' . $dateStr;

        try {
            /** @var \Joomla\CMS\Cache\Controller\CallbackController $cache */
            $cache = Factory::getContainer()->get(CacheControllerFactoryInterface::class)
                ->createCacheController('callback', ['defaultgroup' => 'com_jschedule']);

            $result = $cache->get(array($db, 'loadResult'), array(), md5($cacheId), false);
        } catch (\RuntimeException $e) {
            // TODO: fix logging
            $app->getLogger()->warning(
                Text::sprintf('JLIB_APPLICATION_ERROR_MODULE_LOAD', $e->getMessage()),
                array('category' => 'jerror')
            );

            return "";
        }
        //TODO: move this into finally block
        $query->clear();
        $query = null;
        unset($db);
        return is_null($result) ? "" : $result;
    }

    /**
     * Get the supervisions from the day
     *
     * @return  array
     */
    public function getSupervisions($dateStr = null): array
    {
        /** @var \Joomla\CMS\Application\CMSApplicationInterface $app */
        $app = Factory::getApplication();
        $jinput = $app->input;
        $enabled = $jinput->get('sv_on', 0, 'int');
        if (!$enabled) {
            return array();
        }

        $dateStr = $dateStr ?: $this->getState('list.date', date("Y-m-d"));
        /** @var \Joomla\Database\DatabaseInterface $db */
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('hour', 'hour_label', 'teacher_token', 'teacher_surname', 'teacher_forename', 'sub_teacher_token', 'sub_teacher_surname', 'sub_teacher_forename', 'corridor_token', 'corridor_long', 'mode')))
            ->from($db->quoteName(self::SUPERVISIONS_TABLE_NAME))
            ->where($db->quoteName('published') . ' = 1')
            ->where($db->quoteName('date') . ' = ' . $db->quote($dateStr))
            ->order('teacher_surname ASC,hour ASC,sub_teacher_token ASC');

        $db->setQuery($query);

        // Build a cache ID for the resulting data object
        $cacheId = 'com_vapi.superId' . $dateStr;
        try {
            /** @var \Joomla\CMS\Cache\Controller\CallbackController $cache */
            $cache = Factory::getContainer()->get(CacheControllerFactoryInterface::class)
                ->createCacheController('callback', ['defaultgroup' => 'com_jschedule']);

            $result = $cache->get(array($db, 'loadObjectList'), array(), md5($cacheId), false);
        } catch (\RuntimeException $e) {
            // TODO: fix logging
            $app->getLogger()->warning(
                Text::sprintf('JLIB_APPLICATION_ERROR_MODULE_LOAD', $e->getMessage()),
                array('category' => 'jerror')
            );

            return array();
        }
        //TODO: move this into finally block
        $query->clear();
        $query = null;
        unset($db);
        $this->prettifySupervisions($result);
        return is_null($result) ? array() : $result;
    }

    private function prettifySupervisions(array &$items): void
    {
        array_walk($items, function ($value, $key) {
            $this->prettifySupervisionItem($value);
        });
    }

    private function prettifySupervisionItem(object &$item): void
    {
        assert($item);
        $item->teacher = self::prettifyTeacher($item->teacher_token, $item->teacher_forename, $item->teacher_surname);
        $item->sub_teacher = self::prettifyTeacher($item->sub_teacher_token, $item->sub_teacher_forename, $item->sub_teacher_surname);
        $item->del = ($item->mode == 2);
    }

    /**
     * Get the room plan from the day
     *
     * @return  string
     */
    public function getRooms($dateStr = null): array
    {
        // TODO add caching
        $dateStr = $dateStr ?: $this->getState('list.date', date("Y-m-d"));
        // Create a new query object.
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);

        $query->select($db->quoteName(array('hints')))
            ->from($db->quoteName('#__js_rooms'))
            ->where($db->quoteName('date') . ' = ' . $db->quote($dateStr));

        $db->setQuery($query);
        $result = $db->loadObjectList();
        //TODO: move this into finally block
        $query->clear();
        $query = null;
        unset($db);
        return is_null($result) ? array() : $result;
    }

    private static function mapSortColumn(string $column): string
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

    private static function extendByClassOrder(array &$schedule): void
    {
        foreach ($schedule as &$value) {
            if (preg_match('/(\d+)\D*/', $value->class_token ?? '', $match)) {
                $value->class_order = $match[1];
            } else {
                $value->class_order = $value->class_token;
            }
        }
    }

    private static function orderSchedule(array &$schedule, string $column, string $dir): array
    {
        // getting sort column as array
        $sort1 = self::mapSortColumn($column);
        $flag1 =  SORT_LOCALE_STRING;
        $sort2 = 'block';
        $flag2 =  SORT_NUMERIC;
        $sort3 = '';
        $flag3 =  SORT_NUMERIC;
        if ($sort1 == 'block') {
            $sort2 = 'teacher_token';
            $flag1 = SORT_NUMERIC;
            $flag2 = SORT_LOCALE_STRING;
        } elseif ($sort1 == 'class_token') {
            self::extendByClassOrder($schedule);
            $sort1 = 'class_order';
            $flag1 =  SORT_NUMERIC;
            $sort2 = 'class_token';
            $flag2 =  SORT_LOCALE_STRING;
            $sort3 = 'block';
            $flag3 =  SORT_NUMERIC;
        }
        $primary = array_column($schedule, $sort1);
        $secondary = array_column($schedule, $sort2);
        $sort = (strtolower($dir) == 'asc') ? SORT_ASC : SORT_DESC;
        if ($sort3 == '') {
            array_multisort($primary, $sort, $flag1, $secondary, SORT_ASC, $flag2, $schedule);
        } else {
            $additional = array_column($schedule, $sort3);
            array_multisort($primary, $sort, $flag1, $secondary, $sort, $flag2, $additional, SORT_ASC, $flag3, $schedule);
        }

        return $schedule;
    }

    private static function prettifySchedule(array &$schedule): void
    {
        array_walk($schedule, function ($value, $key) {
            self::prettifyItem($value);
        });
    }

    /**
     * Filters out items with same date, same bock number, same lesson, same teacher. So only one line per block is left.
     * @param   object list of schedule
     * @return  object list of schedule
     */
    private static function compactSchedule(array &$schedule): array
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
            $result[] = $a;
            for ($k = $i + 1; $k < $max; $k++) {
                $b = &$schedule[$k];
                if (self::equalsBlock($a, $b)) {
                    self::compactBlock($a, $b);
                    $i++;
                } else {
                    break;
                }
            }
            $i++;
        }
        return $result;
    }

    private static function compactBlock(object &$a, object &$b): void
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

    private static function prettifyItem(object &$item): void
    {
        assert($item);
        $item->teacher = self::prettifyTeacher($item->teacher_token, $item->teacher_forename, $item->teacher_surname);
        $item->sub_teacher = self::prettifyTeacher($item->sub_teacher_token, $item->sub_teacher_forename, $item->sub_teacher_surname);
        $item->hl_room = ($item->room_token != $item->sub_room_token);
    }

    private static function equalsBlock(object &$a, object &$b): bool
    {
        assert($a);
        assert($b);
        return ($a->date === $b->date &&
            $a->block === $b->block &&
            $a->teacher_token === $b->teacher_token &&
            $a->class_token === $b->class_token &&
            $a->subject_token === $b->subject_token &&
            $a->room_token === $b->room_token
        );
    }

    private static function prettifyTeacher(string &$token, string &$forename, string &$surname): string
    {
        $result = $token;
        if (isset($surname) && $surname !== '' && isset($forename) && $forename !== '') {
            $result = mb_substr($forename, 0, 1) . ". {$surname}";
        } elseif (isset($surname) && $surname !== '') {
            $result = $surname;
        }

        return $result;
    }
}
