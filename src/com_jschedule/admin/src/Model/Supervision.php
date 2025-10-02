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

class Supervision
{
    public int $id;
    public string $hKey;
    public string $date;
    public string $teacherToken;
    public ?string $teacherSurname;
    public ?string $teacherForename;
    public ?string $subTeacherToken;
    public ?string $subTeacherSurname;
    public ?string $subTeacherForename;
    public int $hour;
    public string $hourLabel;
    public ?string $corridorToken;
    public ?string $corridorLong;
    public int $mode;
    public bool $published;
    public ?string $createdAt;
    public ?string $changedAt;

    public function __construct()
    {
        $this->id = 0;
        $this->hKey = '';
        $this->date = '';
        $this->teacherToken = '';
        $this->hour = 1;
        $this->hourLabel = '';
        $this->mode = 1;
        $this->published = false;
    }

    public function hash(): string
    {
        $date = $this->date;
        $hour = $this->hour;
        $teacher = $this->teacherToken;
        return hash('md5', "$date-$hour-$teacher");
    }

    public static function createSupervision($table, $setHash = true): Supervision
    {
        $result = new Supervision();
        $result->id = $table->id;
        $result->date = $table->date;
        $result->teacherToken = is_null($table->teacher_token) ? '' : $table->teacher_token;
        $result->teacherSurname = $table->teacher_surname;
        $result->teacherForename = $table->teacher_forename;
        $result->subTeacherToken = $table->sub_teacher_token;
        $result->subTeacherSurname = $table->sub_teacher_surname;
        $result->subTeacherForename = $table->sub_teacher_forename;
        $result->hour = is_null($table->hour) ? 1 : $table->hour;
        $result->hourLabel = is_null($table->hour_label) ? 1 : $table->hour_label;
        $result->corridorToken = is_null($table->corridor_token) ? '' : $table->corridor_token;
        $result->corridorLong = $table->corridor_long;
        $result->mode = is_null($table->mode) ? 1 : $table->mode;
        $result->published = is_null($table->published) ? true : $table->published;
        $result->createdAt = $table->created_at;
        $result->changedAt = $table->changed_at;
        $result->hKey = $setHash || is_null($table->h_key) ? $result->hash() : $table->h_key;
        return $result;
    }
}
