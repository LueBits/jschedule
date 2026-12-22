<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

use Joomla\CMS\Language\Text;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;

defined('_JEXEC') or die;

/**
 * @var array $displayData
 * @var PresentedLesson $lesson
 */
$lesson = $displayData['lesson'];

$isTeacherSub = !empty($lesson->subTeacher) && $lesson->teacher !== $lesson->subTeacher;
$isRoomSub    = !empty($lesson->subRoom) && $lesson->room !== $lesson->subRoom;
$isSubjectSub = !empty($lesson->subSubject) && $lesson->subject != $lesson->subSubject;
?>

<div class="com-jschedule__lesson<?= $lesson->isImportant ? ' important border-warning' : ''; ?>">

    <div class="column1">
        <?php if ($lesson->isImportant) : ?>
            <i class="fa-solid fa-circle-exclamation text-warning"></i>
        <?php endif; ?>
    </div>

    <div class="column2" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?>">
        <span class="value period">
            <?= $this->escape($lesson->periodLabel); ?>
        </span>
    </div>

    <div class="column3" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SCHOOL_CLASS') ?>">
        <span class="value school-class">
            <?= $this->escape((string) $lesson->classLabel); ?>
        </span>
    </div>

    <div class="column4 teacher" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?>">
        <div class="d-flex flex-column">
            <div class="fw-bold">
                <?= $this->escape(
                    (string) (
                        $lesson->subTeacher
                        ?: $lesson->teacher
                    )
                ); ?>
            </div>

            <?php if ($isTeacherSub): ?>
                <div class="small">
                    <span class="text-muted">
                        statt <?= $this->escape($lesson->teacher); ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="column5 room" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_ROOM') ?>">
        <div class="<?= $isRoomSub ? 'text-warning' : ''; ?>">
            <?= $this->escape(
                (string) (
                    $lesson->subRoom
                    ?: $lesson->room
                )
            ); ?>
        </div>
    </div>

    <div class="column6 subject" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SUBJECT') ?>">
        <div class="<?= $isSubjectSub ? 'text-warning' : ''; ?>">
            <?= $this->escape(
                (string) (
                    $lesson->subSubject
                    ?: $lesson->subject
                )
            ); ?>
        </div>
    </div>

    <?php if (!empty($lesson->hint)) : ?>
        <div class="column1-6 hint">
            <div class="jschedule-lesson__hint">
                <?= $lesson->hint ?>
            </div>
        </div>
    <?php endif; ?>
</div>