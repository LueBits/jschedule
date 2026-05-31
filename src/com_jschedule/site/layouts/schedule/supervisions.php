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

<div class="com-jschedule__supervisions">

    <h2>
        <?= Text::_('COM_JSCHEDULE_SUPERVISIONS'); ?>
    </h2>

    <div class="com-jschedule__container">

        <div class="com-jschedule__supervision heading fw-bold">

            <div class="column1">
                <span class="label">
                    <?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?>
                </span>
            </div>

            <div class="column2">
                <span class="label">
                    <?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?>
                </span>
            </div>

            <div class="column3">
                <span class="label">
                    <?= Text::_('COM_JSCHEDULE_TABLE_HEADER_CORRIDOR') ?>
                </span>
            </div>

        </div>

        <?php foreach ($supervisions as $supervision): ?>

            <div class="com-jschedule__supervision">

                <div class="column1" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?>">
                    <span class="value period">
                        <?= $this->escape($supervision->periodLabel); ?>
                    </span>
                </div>

                <div class="column2" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?>">
                    <span class="value teacher">
                        <?= $this->escape((string) $supervision->subTeacher ?: (string) $supervision->teacher); ?>
                    </span>
                </div>

                <div class="column3" data-label="<?= Text::_('COM_JSCHEDULE_TABLE_HEADER_CORRIDOR') ?>">
                    <span class="value corridor">
                        <?= $this->escape((string) $supervision->corridor); ?>
                    </span>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>