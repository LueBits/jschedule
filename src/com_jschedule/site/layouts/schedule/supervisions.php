<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * @var array $displayData
 */

$supervisions = $displayData['supervisions'] ?? [];

if ($supervisions === []) {
    return;
}
?>

<section class="com-jschedule__supervisions">

    <h2>
        <?= Text::_('COM_JSCHEDULE_SUPERVISIONS'); ?>
    </h2>

    <table class="table">

        <thead>
            <tr>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_CORRIDOR') ?></th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($supervisions as $supervision): ?>

                <tr class="com-jschedule__supervision">

                    <td class="period">
                        <?= htmlspecialchars($supervision->periodLabel); ?>
                    </td>

                    <td class="teacher">
                        <?= htmlspecialchars((string) $supervision->subTeacher ?: (string) $supervision->teacher); ?>
                    </td>

                    <td class="corridor">
                        <?= htmlspecialchars((string) $supervision->corridor); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</section>