<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$lessons = $overview->lessons;

?>

<section class="com-jschedule__lessons">

    <h2>
        <?= Text::_('COM_JSCHEDULE_LESSONS'); ?>
    </h2>

    <?php if ($lessons === []): ?>

        <?php require __DIR__ . '/_empty.php'; ?>

    <?php else: ?>

        <table class="table">

            <thead>
            <tr>
                <th>Std.</th>
                <th>Klasse</th>
                <th>Fach</th>
                <th>Lehrer</th>
                <th>Raum</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($lessons as $lesson): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($lesson->periodLabel); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string) $lesson->class); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string) $lesson->subject); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string) $lesson->subTeacher ?: (string) $lesson->teacher); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string) $lesson->subRoom ?: (string) $lesson->room); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</section>