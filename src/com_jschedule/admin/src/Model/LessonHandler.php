<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Model;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Lenne\Component\JSchedule\Administrator\Helper\DboMixin;
use Joomla\Registry\Registry;
use Lenne\Untis\Import\Untis\WeekDay;
use Joomla\Database\Exception\ExecutionFailureException;

class LessonHandler
{
    use DboMixin;

    private const TABLE_NAME = '#__js_schedules';
    private const TMP_TABLE_NAME = '#__js_tmp_schedules';
    private array $readerParams;
    private bool $overwriteOld = false;

    public function __construct(Registry $params)
    {
        $params ??= new Registry();
        $this->readerParams = array();
        if ($params->get('event_filter_enabled', 0, 'int')) {
            $this->readerParams['filterCancelled'] = '1';
        }
        $this->readerParams['defaultSub'] = $params->get('schedule_default_sub', '', 'string');
        $this->readerParams['heavyTeachers'] = $params->get('heavy_teachers', '', 'string');
        $this->overwriteOld = $params->get('overwrite_old', '0', 'int');
    }

    public function import(string $folder, string $encoding): int
    {
        if ($folder == '') {
            return 0;
        }
        $reader = \Lenne\Untis\Import\Factory::getLessonReader($folder, $encoding, $this->readerParams);
        $lessons = $reader->readLessons();
        $reader = null;
        $this->filterLessons($lessons);
        $this->saveTempLessons($lessons);
        $lessons = null;

        $result = 0;
        foreach ($this->getTempDates() as $date) {
            $lessons = $this->loadTempLessons($date);
            $zippedLessons = $this->compressLessons($lessons);
            $lessons = null;
            $result += $this->saveLessons($zippedLessons);
            $zippedLessons = null;
        }
        $this->clearTempLessons();
        return $result;
    }

    private function insertTempLesson(\Lenne\Untis\Import\Schedule\Lesson &$lesson): bool
    {
        $table = self::TMP_TABLE_NAME;

        // Get a db connection.
        $db = $this->getDbo();
        // Create a new query object.
        $dbo = $this->mapLessonToDbObject($lesson);
        try {
            $result = $db->insertObject($table, $dbo);
        } catch (ExecutionFailureException $e) {
            $app = Factory::getApplication();
            $app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 'error');
            $app->enqueueMessage(var_export($dbo, true), 'error');
            return false;
        } finally {
            $dbo = null;
            unset($db);
        }

        return $result;
    }

    private function saveTempLessons(array &$lessons): int
    {
        $result = 0;
        foreach ($lessons as &$lesson) {
            $result += $this->insertTempLesson($lesson) ? 1 : 0;
        }
        unset($lesson);
        $lessons = null;
        return $result;
    }

    private function getTempDates(): array
    {
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query->select('DISTINCT date')
            ->from($db->quoteName(self::TMP_TABLE_NAME))
            ->order('date ASC');

        $db->setQuery($query);
        $result = $db->loadColumn();
        $query->clear();
        $query = null;
        unset($db);
        return is_null($result) ? array() : $result;
    }

    private function loadTempLessons(string $date): array
    {
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query->select($db->quoteName(array('important', 'teacher_token', 'teacher_surname', 'teacher_forename', 'sub_teacher_token', 'sub_teacher_forename', 'sub_teacher_surname', 'hour', 'block', 'subject_token', 'subject_long', 'sub_subject_token', 'sub_subject_long', 'class_token', 'class_long', 'room_token', 'room_long', 'sub_room_token', 'sub_room_long', 'hints', 'date')))
            ->from($db->quoteName(self::TMP_TABLE_NAME))
            ->where($db->quoteName('date') . " = " . $db->quote($date))
            ->order('date ASC, teacher_token ASC,hour ASC,class_token ASC,subject_token ASC,sub_teacher_token ASC,room_token ASC');

        $db->setQuery($query);
        $rows = $db->loadObjectList();
        $result = array();
        foreach ($rows as $row) {
            $lesson = $this->assignLesson($row);
            $result[] = $lesson;
        }
        $query->clear();
        $query = null;
        $rows = null;
        unset($db);
        return is_null($result) ? array() : $result;
    }

    private function assignLesson(object &$row): \Lenne\Untis\Import\Schedule\Lesson
    {
        $result = new \Lenne\Untis\Import\Schedule\Lesson();
        $result->date = date_create($row->date);
        $result->weekDay = WeekDay::from(intval(date("w", strtotime($row->date))));
        $result->hour = (int)$row->hour;
        $result->course->token = $row->class_token;
        $result->course->name = $row->class_long;
        $result->teacher->token = $row->teacher_token;
        $result->teacher->firstName = $row->teacher_forename;
        $result->teacher->lastName = $row->teacher_surname;
        $result->subTeacher->token = $row->sub_teacher_token;
        $result->subTeacher->firstName = $row->sub_teacher_forename;
        $result->subTeacher->lastName = $row->sub_teacher_surname;
        $result->subject->token = $row->subject_token;
        $result->subject->name = $row->subject_long;
        $result->subSubject->token = $row->sub_subject_token;
        $result->subSubject->name = $row->sub_subject_long;
        $result->room->token = $row->room_token;
        $result->room->name = $row->room_long;
        $result->subRoom->token = $row->sub_room_token;
        $result->subRoom->name = $row->sub_room_long;
        $result->comment = $row->hints;
        unset($row);
        return $result;
    }

    private function clearTempLessons(): int
    {
        $db = $this->getDbo();

        $query = $db->getQuery(true);
        $query->delete($db->quoteName(self::TMP_TABLE_NAME));
        $db->setQuery($query);

        try {
            $result = $db->execute();
        } catch (ExecutionFailureException $e) {
            $app = Factory::getApplication();
            $app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 'error');

            return -1;
        }
        return $result;
    }

    /**
     * filters out items with same bock number and same data. So only one line per block is left.
     * @param   Untisimport\Schedule\Lesson[] list of lessons
     * @return  Untisimport\Schedule\Lesson[] list of lessons
     */
    private function compressLessons(array &$lessons): array
    {
        assert($lessons);

        $max = count($lessons);
        if ($max == 1) {
            return $lessons;
        }
        $result = array();
        $i = 0;
        while ($i < $max) {
            $a = &$lessons[$i];
            $result[] = $a;
            for ($k = $i + 1; $k < $max; $k++) {
                $b = &$lessons[$k];
                if ($this->equalsTeacher($a, $b)) {
                    $this->compactTeacher($a, $b);
                    $i++;
                } else {
                    break;
                }
            }
            $i++;
        }
        return $result;
    }

    private function compactTeacher(\Lenne\Untis\Import\Schedule\Lesson &$a, \Lenne\Untis\Import\Schedule\Lesson &$b): void
    {
        assert($a);
        assert($b);
        $a->comment .= $b->comment;
        $a->course->token = $this->getCompactedClass($a->course->token, $b->course->token);
        $a->course->name = $this->getCompactedClass($a->course->name, $b->course->name);
    }

    private function getCompactedClass(?string $class_a, ?string $class_b): string
    {
        if (is_null($class_a) && !is_null($class_b)) {
            return $class_b;
        } elseif (!is_null($class_a) && is_null($class_b)) {
            return $class_a;
        } elseif (is_null($class_a) && is_null($class_b)) {
            return '';
        }

        $result = '';
        $pattern = '/(\d\d?)(.*)/';
        if (preg_match($pattern, $class_a, $matches_a) && preg_match($pattern, $class_b, $matches_b)) {
            if ($matches_a[1] == $matches_b[1]) {
                $result = $matches_a[1];
            } else {
                $sort = array();
                $sort[] = $matches_a[1];
                $sort[] = $matches_b[1];
                sort($sort,  SORT_NUMERIC);
                $result = "{$sort[0]}/{$sort[1]}";
            }
        } else {
            $result = "{$class_a}/{$class_b}";
        }
        return $result;
    }

    private function equalsTeacher(\Lenne\Untis\Import\Schedule\Lesson &$a, \Lenne\Untis\Import\Schedule\Lesson &$b): bool
    {
        assert($a);
        assert($b);
        return ($a->date == $b->date &&
            $a->hour == $b->hour &&
            $a->teacher->token == $b->teacher->token);
    }

    private function updateLesson(\Lenne\Untis\Import\Schedule\Lesson &$lesson, int $id, string $hKey, string $date, bool $important): bool
    {
        $table = self::TABLE_NAME;
        // Get a db connection.
        $dbo = $this->mapLessonToDbObject($lesson, $hKey);
        $dbo->id = $id;
        // changed for very date!
        $now = new \DateTime();
        $changed = date_format($now, "Y-m-d H:i:s");
        $lessonDate = \DateTime::createFromFormat("Y-m-d", $date);
        $dbo->important = $important || (date_diff($now->setTime(0, 0, 0), $lessonDate)->d == 0);
        // don't allow to override the hints
        $dbo->hints = null;
        $dbo->changed_at = $changed;
        $db = $this->getDbo();
        try {
            $result = $db->updateObject($table, $dbo, 'id', false);
        } catch (ExecutionFailureException $e) {
            $app = Factory::getApplication();
            $app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 'error');

            return false;
        } finally {
            $dbo = null;
            unset($db);
        }

        return $result;
    }

    private function insertLesson(\Lenne\Untis\Import\Schedule\Lesson &$lesson, string $hKey): bool
    {
        $table = self::TABLE_NAME;
        // Get a db connection.
        $db = $this->getDbo();
        $dbo = $this->mapLessonToDbObject($lesson, $hKey);
        try {
            $result = $db->insertObject($table, $dbo);
        } catch (ExecutionFailureException $e) {
            $app = Factory::getApplication();
            $app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 'error');

            return false;
        } finally {
            $dbo = null;
            unset($db);
        }
        return $result;
    }

    private function mapLessonToDbObject(\Lenne\Untis\Import\Schedule\Lesson &$lesson, string $hKey = null)
    {
        $result = new \stdClass();
        if (isset($hKey)) {
            $result->h_key = $hKey;
        }
        if (isset($lesson->comment)) {
            $result->hints = $lesson->comment;
        }
        $result->date               = $lesson->date->format('Y-m-d');
        $result->hour               = $lesson->hour;
        $result->block              = intdiv($lesson->hour + 1, 2);
        $result->teacher_token      = $lesson->teacher->token;
        $result->teacher_forename   = $lesson->teacher->firstName;
        $result->teacher_surname    = $lesson->teacher->lastName;
        $result->sub_teacher_token  = $lesson->subTeacher->token;
        $result->sub_teacher_forename = $lesson->subTeacher->firstName;
        $result->sub_teacher_surname = $lesson->subTeacher->lastName;
        $result->subject_token      = $lesson->subject->token;
        $result->subject_long       = $lesson->subject->name;
        $result->sub_subject_token  = $lesson->subSubject->token;
        $result->sub_subject_long   = $lesson->subSubject->name;
        $result->class_token        = $lesson->course->token;
        $result->class_long         = $lesson->course->name;
        $result->room_token         = $lesson->room->token;
        $result->room_long          = $lesson->room->name;
        $result->sub_room_token     = $lesson->subRoom->token;
        $result->sub_room_long      = $lesson->subRoom->name;

        unset($lesson);
        return $result;
    }

    private function getLessonHKeys(array &$lessons)
    {
        foreach ($lessons as &$lesson) {
            yield $this->hashLesson($lesson);
        }
        unset($lesson);
        unset($lessons);
    }

    private function getLessionHKeysRows(array &$lessons): array
    {
        if (empty($lessons)) {
            return array();
        }

        $table = self::TABLE_NAME;
        $h_keys = '';
        foreach ($this->getLessonHKeys($lessons) as $key) {
            $h_keys .= "'" . $key . "',";
        }
        $h_keys = rtrim($h_keys, ',');

        // Get a db connection.
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query->select(array('id', 'h_key', 'date', 'sub_teacher_token', 'important'))
            ->from($db->quoteName($table))
            ->where($db->quoteName('h_key') . " IN (" . $h_keys . ')');

        $db->setQuery($query);
        $result = $db->loadAssocList('h_key');

        $query->clear();
        $query = null;
        $h_keys = null;
        unset($db);
        return $result;
    }

    private function filterLessons(array &$lessons): int
    {
        if ($this->overwriteOld) {
            return 0;
        }

        $result = 0;
        $today = (new \DateTime())->setTime(0, 0, 0);
        for ($i = count($lessons) - 1; $i >= 0; $i--) {
            $lesson = &$lessons[$i];
            if ($today > $lesson->date) {
                $result += 1;
                unset($lessons[$i]);
            }
        }

        return $result;
    }

    private function saveLessons(array &$lessons): int
    {
        $result = 0;
        $hKeys = $this->getLessionHKeysRows($lessons);
        foreach ($lessons as &$lesson) {
            try {
                $res = false;
                $hKey = $this->hashLesson($lesson);
                if (array_key_exists($hKey, $hKeys)) {
                    $important = (bool)$hKeys[$hKey]['important'];
                    $res = $this->updateLesson($lesson, $hKeys[$hKey]['id'], $hKey, $hKeys[$hKey]['date'], $important);
                } else {
                    $res = $this->insertLesson($lesson, $hKey);
                }
                if ($res) {
                    $result++;
                } else {
                    //TODO ERROR HANDLING
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                var_dump($lesson);
            }
        }
        $hKeys = null;

        return $result;
    }

    private function hashLesson(\Lenne\Untis\Import\Schedule\Lesson &$lesson): string
    {
        $date = $lesson->date->format('Y-m-d');
        $hour = $lesson->hour;
        $teacher = $lesson->teacher->token;
        $course = $lesson->course->token;
        return hash('md5', "$date-$hour-$teacher-$course");
    }
}
