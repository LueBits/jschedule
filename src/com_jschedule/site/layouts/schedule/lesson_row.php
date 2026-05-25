<?php

declare(strict_types=1);

defined('_JEXEC') or die;

/**
 * @var array $displayData
 */

$lesson = $displayData['lesson'];

$isTeacherSub = !empty($lesson->subTeacher) && $lesson->teacher !== $lesson->subTeacher;
$isRoomSub    = !empty($lesson->subRoom) && $lesson->room !== $lesson->subRoom;
$isSubjectSub = !empty($lesson->subSubject) && $lesson->subject != $lesson->subSubject;
?>

<tr class="com-jschedule__lesson <?= $lesson->$isCritical ? 'is-critical' : ''; ?>">
    <td class="<?= $lesson->$isCritical ? 'is-critical' : ''; ?>"></td>

    <td class="period">
        <?= $this->escape($lesson->periodLabel); ?>
    </td>

    <td class="class">
        <?= $this->escape((string) $lesson->class); ?>
    </td>

    <td class="teacher">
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
                <div class="small mt-1">
                    <span class="text-muted">
                        statt <?= $this->escape($lesson->teacher); ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
    </td>

    <td class="room">
        <div class="<?= $isRoomSub ? 'text-warning' : ''; ?>">
            <?= $this->escape(
                (string) (
                    $lesson->subRoom
                    ?: $lesson->room
                )
            ); ?>
        </div>
    </td>

    <td class="subject">
        <div class="<?= $isSubjectSub ? 'text-warning' : ''; ?>">
            <?= $this->escape(
                (string) (
                    $lesson->subSubject
                    ?: $lesson->subject
                )
            ); ?>
        </div>
    </td>

</tr>