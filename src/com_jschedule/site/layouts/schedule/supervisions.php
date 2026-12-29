<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */


defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

/**
 * @var array $displayData
 */

$supervisions = $displayData['supervisions'] ?? [];
$updated_at   = $displayData['updated_at'] ?? null;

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


    <?php if (!empty($updated_at)) : ?>
    <?php
    
    $dateUtc = new DateTime($updated_at, new DateTimeZone('UTC'));

    // Joomla's configured Timezone
    $config = Factory::getApplication()->getConfig();
    $timezone = $config->get('offset', 'UTC');
    $dateUtc->setTimezone(new DateTimeZone($timezone));

    // Formatting of timezone
    $formatted = HTMLHelper::_('date', $dateUtc->format('Y-m-d H:i:s'), Text::_('DATE_FORMAT_LC6'));
    ?>
    <div class="com-jschedule__updated_at">
        <span class="text-muted">
            <?= Text::_('COM_JSCHEDULE_UPDATED_AT') ?>
            <?= $formatted ?>
        </span>
    </div>
<?php endif; ?>

    </div>

</div>