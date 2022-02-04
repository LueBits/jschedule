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

use phpDocumentor\Reflection\DocBlock\Tags\Var_;
use \Untisimport\Schedule\Lesson;

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelUpload extends JModelItem
{
    private const DEBUG = true;
    private const MAX_VALUES = 200;
    private const TABLE_NAME = '#__js_schedules';
    private $encoding = "CP1252";

    public function getEncoding(): string
    {
        return $this->encoding;
    }

    public function saveLessons(array &$lessons): int
    {
        if (self::DEBUG) {
            self::log();
        }
        $hashedLessons = $this->hashLessons($lessons);
        if (self::DEBUG) {
            self::log();
        }
        $result = $this->saveHashedLessons($hashedLessons);
        if (self::DEBUG) {
            self::log();
        }
        unset($hashedLessons);
        if (self::DEBUG) {
            self::log();
        }
        return $result;
    }

    private function saveHashedLessons(array &$lessons): int
    {
        $result = 0;
        for ($i = 0; $i < count($lessons); $i += self::MAX_VALUES) {
            $lessonSlice = array_slice($lessons, $i, min(self::MAX_VALUES, count($lessons) - $i));
            $result += $this->saveHashedSlicedLessons($lessonSlice);
            unset($lessonSlice);
            if (self::DEBUG) {
                break;
            }
        }

        return $result;
    }

    private function updateLesson(object &$lesson, int $id, string $hKey): bool
    {
        if (self::DEBUG) {
            self::log();
        }
        // Get a db connection.
        $dbo = $this->mapToDbObject($lesson, $hKey);
        $dbo->id = $id;
        // don't allow to override the hints
        $dbo->hints = null;
        $db = JFactory::getDbo();
        $result = $db->updateObject(self::TABLE_NAME, $dbo, 'id');

        unset($dbo);
        unset($db);

        return $result;
    }

    private function insertLesson(object &$lesson, string $hKey): bool
    {
        if (self::DEBUG) {
            self::log();
        }

        // Get a db connection.
        $db = JFactory::getDbo();
        // Create a new query object.
        $dbo = $this->mapToDbObject($lesson, $hKey);
        $result = $db->insertObject(self::TABLE_NAME, $dbo);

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
        if (isset($lesson->teacherSubstitude)) {
            $result->substitute_token = $lesson->teacherSubstitude->token;
            $result->substitute_long = $lesson->teacherSubstitude->getFullName();
        }
        $result->date           = $lesson->date->format('Y-m-d');
        $result->hour           = $lesson->hour;
        $result->block          = intdiv($lesson->hour + 1, 2);
        $result->teacher_token  = $lesson->teacher->token;
        $result->teacher_long   = $lesson->teacher->getFullName();
        $result->lesson_token   = $lesson->lesson->subjectToken;
        $result->lesson_long    = "";
        $result->class_token    = $lesson->course->token;
        $result->class_long     = $lesson->course->name;
        $result->room_token     = $lesson->room->token;
        $result->room_long      = $lesson->room->name;

        return $result;
    }

    private function saveHashedSlicedLessons(array &$lessons): int
    {
        if (self::DEBUG) {
            self::log();
        }

        $result = 0;
        // Get a db connection.
        $db = JFactory::getDbo();
        // Create a new query object.
        $query = $db->getQuery(true);
        //TODO wir brauchen noch die id!
        $hKeys = "'" . implode("','", array_keys($lessons)) . "'";
        $query->select(array('id', 'h_key'))
            ->from($db->quoteName(self::TABLE_NAME))
            ->where($db->quoteName('h_key') . " IN (" . $hKeys . ')');

        $db->setQuery($query);
        $hKeys = $db->loadAssocList('h_key');

        if (self::DEBUG) {
            self::log();
        }
        $query->clear();
        $query = null;
        $db = null;
        if (self::DEBUG) {
            self::log();
        }
        foreach ($lessons as $hKey => $lesson) {
            $res = false;
            if (array_key_exists($hKey, $hKeys)) {
                $res = $this->updateLesson($lesson, $hKeys[$hKey]['id'], $hKey);
            } else {
                $res = $this->insertLesson($lesson, $hKey);
            }
            if ($res) {
                $result++;
            } else {
                //TODO ERROR HANDLING
            }
        }

        return $result;
    }

    private function hashLessons(array &$lessons): array
    {
        $result = array();
        /* @var $lesson Lesson */
        foreach ($lessons as $lesson) {
            $date = $lesson->date->format('Y-m-d');
            $hour = $lesson->hour;
            $course = $lesson->course->token;
            $key = hash('md5', "$date-$hour-$course");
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
