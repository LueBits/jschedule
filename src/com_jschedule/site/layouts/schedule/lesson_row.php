<?php

declare(strict_types=1);

defined('_JEXEC') or die;

/**
 * @var array $displayData
 */

$lesson = $displayData['lesson'];

?>

<tr class="<?= $lesson->$isCritical ? 'is-critical' : ''; ?>">
    <td class="<?= $lesson->$isCritical ? 'is-critical' : ''; ?>"></td>

    <td>
        <?= $this->escape($lesson->periodLabel); ?>
    </td>

    <td>
        <?= $this->escape((string) $lesson->class); ?>
    </td>

    <td>
        <?= $this->escape((string) (
            $lesson->subTeacher
            ?: $lesson->teacher
        )); ?>
    </td>

    <td>
        <?= $this->escape(
            (string) (
                $lesson->subRoom
                ?: $lesson->room
            )
        ); ?>
    </td>

    <td>
        <?= $this->escape((string) $lesson->subject); ?>
    </td>

</tr>