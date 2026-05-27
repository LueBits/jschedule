<?php

declare(strict_types=1);

use Lenne\Component\JSchedule\Site\DTO\PresentedLesson;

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

<tr class="com-jschedule__lesson <?= $lesson->isCritical ? 'is-critical' : ''; ?>">
    <td class="<?= $lesson->isCritical ? 'is-critical' : ''; ?>"></td>

    <td class="period">
        <?= htmlspecialchars($lesson->periodLabel); ?>
    </td>

    <td class="class">
        <?= htmlspecialchars((string) $lesson->classLabel); ?>
    </td>

    <td class="teacher">
        <div class="d-flex flex-column">
            <div class="fw-bold">
                <?= htmlspecialchars(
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
            <?= htmlspecialchars(
                (string) (
                    $lesson->subRoom
                    ?: $lesson->room
                )
            ); ?>
        </div>
    </td>

    <td class="subject">
        <div class="<?= $isSubjectSub ? 'text-warning' : ''; ?>">
            <?= htmlspecialchars(
                (string) (
                    $lesson->subSubject
                    ?: $lesson->subject
                )
            ); ?>
        </div>
    </td>

</tr>