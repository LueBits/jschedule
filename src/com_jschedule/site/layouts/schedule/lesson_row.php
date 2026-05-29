<?php

declare(strict_types=1);

use Joomla\CMS\Language\Text;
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
    <td class="<?= $lesson->isCritical ? 'is-critical' : ''; ?>"
        data-label="!"></td>

    <td class="period" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?>">
        <?= $this->escape($lesson->periodLabel); ?>
    </td>

    <td class="class" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SCHOOL_CLASS') ?>">
        <?= $this->escape((string) $lesson->classLabel); ?>
    </td>

    <td class="teacher" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?>">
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

    <td class="room" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_ROOM') ?>">
        <div class="<?= $isRoomSub ? 'text-warning' : ''; ?>">
            <?= $this->escape(
                (string) (
                    $lesson->subRoom
                    ?: $lesson->room
                )
            ); ?>
        </div>
    </td>

    <td class="subject" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SUBJECT') ?>">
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

<?php if (!empty($lesson->hint)) : ?>
    <tr class="com-jschedule__lesson-hint-row">
        <td colspan="6">

            <div class="jschedule-lesson__hint">
                <?= nl2br($this->escape($lesson->hint)); ?>
            </div>

        </td>
    </tr>
<?php endif; ?>