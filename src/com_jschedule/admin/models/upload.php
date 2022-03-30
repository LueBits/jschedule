<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelUpload extends JModelItem
{
    private const MAX_VALUES = 200;
    private const TABLE_NAME = '#__js_schedules';
    private const TMP_TABLE_NAME = '#__js_tmp_schedules';
    private string $encoding = "CP1252";

    public function import(string $folder): int
    {
        if ($folder == '') {
            return 0;
        }

        $reader = \Untisimport\Factory::getLessonReader($folder, $this->encoding);
        $lessons = $reader->readLessons();
        $result = $this->saveLessons($lessons, true);
        unset($lessons);
        self::log();
        if ($result > 1) {
            $lessons = $this->loadTempLessons();
            self::log();
            $zipped_lessons = $this->compressLessons($lessons);
            self::log();
            unset($lessons);
            self::log();
            $result = $this->saveLessons($zipped_lessons, false);
            unset($zipped_lessons);
            self::log();
            $this->clearTempLessons();
            self::log();
            die();
        }
        $this->setState('upload', $result);
        return $result;
    }

    private function loadTempLessons(): array
    {
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select($db->quoteName(array('important', 'teacher_token', 'teacher_surname', 'teacher_forename', 'sub_teacher_token', 'sub_teacher_forename', 'sub_teacher_surname', 'hour', 'block', 'subject_token', 'subject_long', 'sub_subject_token', 'sub_subject_long', 'class_token', 'class_long', 'room_token', 'room_long', 'sub_room_token', 'sub_room_long', 'hints', 'date')));
        $query->from($db->quoteName(self::TMP_TABLE_NAME));
        $query->order('teacher_token ASC,hour ASC,class_token ASC,subject_token ASC,sub_teacher_token ASC,room_token ASC');

        $db->setQuery($query);
        $rows = $db->loadObjectList();
        $result = array();
        foreach ($rows as $row) {
            $lesson = $this->assignLesson($row);
            $result[] = $lesson;
        }
        unset($rows);
        return is_null($result) ? array() : $result;
    }

    private function assignLesson(object $row): \Untisimport\Schedule\Lesson
    {
        $result = new \Untisimport\Schedule\Lesson();
        $result->date = date_create($row->date);
        $result->weekDay = date("w", strtotime($row->date));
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
        $result->subRoom->long = $row->sub_room_long;
        $result->comment = $row->hints;
        return $result;
    }

    private function clearTempLessons(): int
    {
        $db = JFactory::getDbo();

        $query = $db->getQuery(true);
        $query->delete($db->quoteName(self::TMP_TABLE_NAME));
        $db->setQuery($query);

        return $db->execute();
    }

    /**
     * filters out items with same bock number and same data. So only one line per block is left.
     * @param   object list of lessons
     * @return  object list of lessons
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

    private function compactTeacher(object &$a, object &$b): void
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
        return ($a->date == $b->date &&
            $a->hour == $b->hour &&
            $a->teacher->token == $b->teacher->token);
    }

    private function saveLessons(array &$lessons, bool $temp): int
    {
        $hashedLessons = $this->hashLessons($lessons);
        $result = $this->saveHashedLessons($hashedLessons, $temp);
        unset($hashedLessons);
        return $result;
    }

    private function saveHashedLessons(array &$lessons, bool $temp): int
    {
        $result = 0;
        for ($i = 0; $i < count($lessons); $i += self::MAX_VALUES) {
            $lessonSlice = array_slice($lessons, $i, min(self::MAX_VALUES, count($lessons) - $i));
            $result += $this->saveHashedSlicedLessons($lessonSlice, $temp);
            unset($lessonSlice);
        }

        return $result;
    }

    private function updateLesson(object &$lesson, int $id, string $hKey, string $date, bool $important, string $table = null): bool
    {
        if (is_null($table)) {
            $table = self::TABLE_NAME;
        }
        // Get a db connection.
        $dbo = $this->mapToDbObject($lesson, $hKey);
        $dbo->id = $id;
        // changed for very date!
        $now = new \DateTime();
        $lessonDate = \DateTime::createFromFormat("Y-m-d", $date);
        $dbo->important = $important || (date_diff($now->setTime(0, 0, 0), $lessonDate)->d == 0);
        // don't allow to override the hints
        $dbo->hints = null;
        $db = JFactory::getDbo();
        $result = $db->updateObject($table, $dbo, 'id');

        unset($dbo);
        unset($db);

        return $result;
    }

    private function insertLesson(object &$lesson, string $hKey, string $table = null): bool
    {
        if (is_null($table)) {
            $table = self::TABLE_NAME;
        }
        // Get a db connection.
        $db = JFactory::getDbo();
        // Create a new query object.
        $dbo = $this->mapToDbObject($lesson, $hKey);
        $result = $db->insertObject($table, $dbo);

        unset($dbo);
        unset($db);

        return $result;
    }

    private function mapToDbObject(object &$lesson, string $hKey)
    {
        $result = new stdClass();
        $result->h_key = $hKey;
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

        return $result;
    }

    private function saveHashedSlicedLessons(array &$lessons, bool $temp): int
    {
        $result = 0;
        $hKeys = array();
        $table = self::TMP_TABLE_NAME;
        if (!$temp) {
            $table = self::TABLE_NAME;
            // Get a db connection.
            $db = JFactory::getDbo();
            // Create a new query object.
            $query = $db->getQuery(true);
            $hKeys = "'" . implode("','", array_keys($lessons)) . "'";
            $query->select(array('id', 'h_key', 'date', 'sub_teacher_token', 'important'))
                ->from($db->quoteName($table))
                ->where($db->quoteName('h_key') . " IN (" . $hKeys . ')');

            $db->setQuery($query);
            $hKeys = $db->loadAssocList('h_key');

            $query->clear();
            unset($query);
            unset($db);
        }
        foreach ($lessons as $hKey => &$lesson) {
            $res = false;
            if (array_key_exists($hKey, $hKeys)) {
                $important = (bool)$hKeys[$hKey]['important'];
                $res = $this->updateLesson($lesson, $hKeys[$hKey]['id'], $hKey, $hKeys[$hKey]['date'], $important, $table);
            } else {
                $res = $this->insertLesson($lesson, $hKey, $table);
            }
            if ($res) {
                $result++;
            } else {
                //TODO ERROR HANDLING
            }
        }
        unset($hKeys);
        
        return $result;
    }

    private function hashLessons(array &$lessons): array
    {
        $result = array();
        /* @var $lesson Lesson or db row */
        foreach ($lessons as &$lesson) {
            $date = $lesson->date->format('Y-m-d');
            $hour = $lesson->hour;
            $teacher = $lesson->teacher->token;
            $course = $lesson->course->token;
            $key = hash('md5', "$date-$hour-$teacher-$course");
            $result[$key] = $lesson;
        }
        return $result;
    }

    private static function log()
    {
        $trace = debug_backtrace();
        $caller = $trace[1];

        echo "Called by {$caller['function']}";
        if (isset($caller['class'])) {
            echo " in {$caller['class']}";
        }
        echo "<br>memory usage: " . memory_get_usage() . "<br>";
    }
}
