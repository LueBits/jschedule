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
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;

/**
 * HelloWorld Model
 *
 * @since  0.0.1
 */
class JScheduleModelAdmin extends BaseDatabaseModel
{
    private const TABLE_SCHEDULES = '#__js_schedules';
    private const TABLE_HINTS = '#__js_hints';
    private const TABLE_SUPERVISIONS = '#__js_supervisions';

    public function deleteSchedulesBefore(string $deleteDate) {
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $query->delete($db->quoteName(self::TABLE_SCHEDULES))
            ->where($db->quoteName('date') . " < " . $db->quote($deleteDate));

        $db->setQuery($query);
        $result = $db->execute();
        $query->clear();
        $query = null;
        unset($db);
        return $result;
    }

    public function deleteHintsBefore(string $deleteDate)
    {
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $query->delete($db->quoteName(self::TABLE_HINTS))
            ->where($db->quoteName('date') . " < " . $db->quote($deleteDate));

        $db->setQuery($query);
        $result = $db->execute();
        $query->clear();
        $query = null;
        unset($db);
        return $result;
    }

    public function deleteSupervisionsBefore(string $deleteDate)
    {
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $query->delete($db->quoteName(self::TABLE_SUPERVISIONS))
            ->where($db->quoteName('date') . " < " . $db->quote($deleteDate));

        $db->setQuery($query);
        $result = $db->execute();
        $query->clear();
        $query = null;
        unset($db);
        return $result;
    }
}