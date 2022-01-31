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
    private $message;
    private $encoding = "CP1252";

    public function getEncoding(): string
    {
        return $this->encoding;
    }

    public function saveLessons(array $lessons): int
    {
        // Get a db connection.
        $db = JFactory::getDbo();

        // Create a new query object.
        $query = $db->getQuery(true);
// TODO index für hour+class_token+date
//TODO changed_at, changed_by, created_at, created_by hinzufügen
        // 1. für lessons alle update-ids ermitteln
        // 2. updates durchführen
        // 3. inserts durchführen
        return 0;
    }

    /**
     * Get the message
     *
     * @return  string  The message to be displayed to the user
     */
    public function getMsg()
    {
        if (!isset($this->message)) {
            $this->message = 'Hello World!';
        }

        return $this->message;
    }
}
