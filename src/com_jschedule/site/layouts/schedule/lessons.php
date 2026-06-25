<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\HTML\HTMLHelper;

/**
 * @var array $displayData
 */

$lessons    = $displayData['lessons'] ?? [];
$updated_at = $displayData['updated_at'];

?>
<div class="com-jschedule__lessons">

    <h2>
        <?= Text::_('COM_JSCHEDULE_LESSONS'); ?>
    </h2>

    <?php if ($lessons === []) : ?>

        <?= LayoutHelper::render('schedule.empty'); ?>

    <?php else : ?>

        <div class="com-jschedule__container">

            <div class="com-jschedule__lesson heading fw-bold">

                <div class="column1">
                    <span class="label">!</span>
                </div>
                <div class="column2">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?></span>
                </div>
                <div class="column3">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SCHOOL_CLASS') ?></span>
                </div>
                <div class="column4">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?></span>
                </div>
                <div class="column5">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_ROOM') ?></span>
                </div>
                <div class="column6">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SUBJECT') ?></span>
                </div>
                <div class="column1-6">
                    <span class="label"><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_HINT') ?></span>
                </div>

            </div>

            <?php foreach ($lessons as $lesson) : ?>

                <?= LayoutHelper::render(
                    'schedule.lesson',
                    [
                        'lesson' => $lesson,
                    ]
                ); ?>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <?php if (!empty($updated_at)) : ?>
    <?php
    $dateUtc = new DateTime($updated_at, new DateTimeZone('UTC'));

    $config   = \JFactory::getConfig();                                                                 // Jooml's configured Timezone
    $timezone = $config->get('offset', 'UTC');
    $dateUtc->setTimezone(new DateTimeZone($timezone));

    $formatted = HTMLHelper::_('date', $dateUtc->format('Y-m-d H:i:s'), Text::_('DATE_FORMAT_LC6'));      // Formatting of timezone
    ?>
    <div class="com-jschedule__updated_at">
        <span class="text-muted">
            <?= Text::_('COM_JSCHEDULE_UPDATED_AT') ?>
            <?= $formatted ?>
        </span>
    </div>
<?php endif; ?>
</div>