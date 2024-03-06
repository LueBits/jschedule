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

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

jimport('joomla.html.parameter');

require_once 'upload.supervision.php';
require_once 'upload.lesson.php';

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelUpload extends BaseDatabaseModel
{
    private string $encoding = "CP1252";

    public function import(string $folder): int
    {
        if ($folder == '') {
            return 0;
        }
        $result = 0;
        $params = ComponentHelper::getParams('com_jschedule');
        $enabled = $params->get('schedule_import_enabled', 0, 'int');
        if ($enabled) {
            
            // import schedules
            $handler = new LessonHandler($params);
            $result += $handler->import($folder, $this->encoding);
            unset($handler);
        }
        $enabled = $params->get('supervision_import_enabled', 0, 'int');
        if ($enabled) {
            // import supervisions
            $handler = new SupervisionHandler();
            $result += $handler->import($folder, $this->encoding);
            unset($handler);
        }
        
        //TODO add error message
        $this->setState('upload', $result);
        return $result;
    }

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
