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

require_once 'upload.supervision.php';
require_once 'upload.lesson.php';

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelUpload extends JModelItem
{
    private string $encoding = "CP1252";

    public function import(string $folder): int
    {
        if ($folder == '') {
            return 0;
        }
        $handler = new LessonHandler();
        $result = $handler->import($folder, $this->encoding);
        unset($handler);

        // importing the supervisions
        $handler = new SupervisionHandler();
        $result += $handler->import($folder, $this->encoding);
        unset($handler);
        
        //TODO add error message
        $this->setState('upload', $result);
        return $result;
    }

    // private function hashLessons(array &$lessons): array
    // {
    //     $result = array();
    //     /* @var $lesson Lesson or db row */
    //     foreach ($lessons as &$lesson) {
    //         $key = $this->hashLesson($lesson);
    //         $result[$key] = $lesson;
    //     }
    //     return $result;
    // }

    private static function log(string $message = null)
    {
        if (isset($message)) {
            echo $message . '<br>';
        }
        $trace = debug_backtrace();
        $caller = $trace[1];

        echo "Called by {$caller['function']}";
        if (isset($caller['class'])) {
            echo " in {$caller['class']}";
        }
        echo "<br>memory usage: " . memory_get_usage() . "<br>";
    }
}
