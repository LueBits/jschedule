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

class Schedule
{
    public int $id;
    public string $hKey;
    public string $date;
    public bool $important;
    public string $teacherToken;
    public ?string $teacherSurname;
    public ?string $teacherForename;
    public ?string $subTeacherToken;
    public ?string $subTeacherSurname;
    public ?string $subTeacherForename;
    public int $hour;
    public int $block;
    public string $subjectToken;
    public ?string $subjectLong;
    public string $subSubjectToken;
    public ?string $subSubjectLong;
    public string $classToken;
    public ?string $classLong;
    public ?string $hints;
    public ?string $roomToken;
    public ?string $roomLong;
    public ?string $subRoomToken;
    public ?string $subRoomLong;
    public bool $published;
    public ?string $createdAt;
    public ?string $changedAt;

    public function hash(): string
    {
        $date = $this->date;
        $hour = $this->hour;
        $teacher = $this->teacherToken;
        $course = $this->classToken;
        return hash('md5', "$date-$hour-$teacher-$course");
    }

    public static function createSchedule($table, $setHash = true): Schedule
    {
        $result = new Schedule();
        $result->id = $table->id;
        $result->date = $table->date;
        $result->important = is_null($table->important) ? false : $table->important;
        $result->teacherToken = is_null($table->teacher_token) ? '' : $table->teacher_token;
        $result->teacherSurname = $table->teacher_surname;
        $result->teacherForename = $table->teacher_forename;
        $result->subTeacherToken = $table->sub_teacher_token;
        $result->subTeacherSurname = $table->sub_teacher_surname;
        $result->subTeacherForename = $table->sub_teacher_forename;
        $result->hour = is_null($table->hour) ? 1 : $table->hour;
        $result->block = is_null($table->block) ? 1 : $table->block;
        $result->subjectToken = is_null(($table->subject_token) ? '' : $table->subject_token);
        $result->subjectLong = $table->subject_long;
        $result->subSubjectToken = is_null($table->sub_subject_token) ? '' : $table->sub_subject_token;
        $result->subSubjectLong = $table->sub_subject_long;
        $result->classToken = is_null($table->class_token) ? '' : $table->class_token;
        $result->classLong = $table->class_long;
        $result->hints = $table->hints;
        $result->roomToken = $table->room_token;
        $result->roomLong = $table->room_long;
        $result->subRoomToken = $table->sub_room_token;
        $result->subRoomLong = $table->sub_room_long;
        $result->published = is_null($table->published) ? true : $table->published;
        $result->createdAt = $table->created_at;
        $result->changedAt = $table->changed_at;
        $result->hKey = $setHash || is_null($table->h_key) ? $result->hash() : $table->h_key;
        return $result;
    }
}
