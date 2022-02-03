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

use \Untisimport\Schedule\Lesson;

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelUpload extends JModelItem
{
    private const MAX_VALUES = 200;
    private $encoding = "CP1252";

    public function getEncoding(): string
    {
        return $this->encoding;
    }

    public function saveLessons(array $lessons): int
    {
        // adding the hash key
        $hashedLessons = $this->hashLessons($lessons);
        return $this->saveHashedLessons($hashedLessons);
    }

    private function saveHashedLessons(array $lessons): int
    {
        $result = 0;
        for ($i = 0; $i < count($lessons); $i += self::MAX_VALUES) {
            $lessonSlice = array_slice($lessons, $i, min(self::MAX_VALUES, count($lessons) - $i));
            $result += $this->saveHashedSlicedLessons($lessonSlice);
        }

        return $result;
    }

    private function updateLessons(array $lessons): int
    {
        return 0;
    }

    private function insertLessons(array $lessons): int
    {
        return 0;
    }

    private function saveHashedSlicedLessons(array $lessons): int
    {
        // Get a db connection.
        $db = JFactory::getDbo();
        // Create a new query object.
        $query = $db->getQuery(true);

        $h_keys = "'" . implode("','", array_keys($lessons)) . "'";                
        $query->select('*')
            ->from($db->quoteName('#__js_schedules'))
            ->where($db->quoteName('h_key') . " IN (" . $h_keys.')');
        
        $db->setQuery($query);
        $results = $db->loadObjectList();

        var_dump($results);
        return 0;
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
}
