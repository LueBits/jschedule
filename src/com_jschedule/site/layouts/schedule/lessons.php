<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

/**
 * @var array $displayData
 */

$lessons = $displayData['lessons'] ?? [];

if ($lessons === []) {
    return;
}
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

        <table class="table">

            <thead>
            <tr>
                <th>!</th>
                <th>Sunde</th>
                <th>Klasse/Kurs</th>
                <th>Lehrer</th>
                <th>Raum</th>
                <th>Fach</th>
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