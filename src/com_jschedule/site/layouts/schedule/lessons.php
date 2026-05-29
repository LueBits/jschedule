<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

/**
 * @var array $displayData
 */

$lessons = $displayData['lessons'] ?? [];

?>

<section class="com-jschedule__lessons">

    <h2>
        <?= Text::_('COM_JSCHEDULE_LESSONS'); ?>
    </h2>

    <?php if ($lessons === []) : ?>

        <?= LayoutHelper::render(
            'schedule.empty'
        ); ?>

    <?php else : ?>

        <table class="com-jschedule__table table">

            <thead>
            <tr>
                <th>!</th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_PERIOD') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SCHOOL_CLASS') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_TEACHER') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_ROOM') ?></th>
                <th><?= Text::_('COM_JSCHEDULE_TABLE_HEADER_SUBJECT') ?></th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($lessons as $lesson) : ?>

                <?= LayoutHelper::render(
                    'schedule.lesson_row',
                    [
                        'lesson' => $lesson,
                    ]
                ); ?>

            <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</section>