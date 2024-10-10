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

class Hint
{
    public int $id;
    public string $date;
    public ?string $hints;
    public bool $published;
    public ?string $createdAt;
    public ?string $changedAt;

    public static function createHint($table)
    {
        $result = new Hint();
        $result->id = $table->id;
        $result->date = $table->date;
        $result->hints = $table->hints;
        $result->published = is_null($table->published) ? true : $table->published;
        $result->createdAt = $table->created_at;
        $result->changedAt = $table->changed_at;
        return $result;
    }
}
