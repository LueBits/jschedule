<?php

declare(strict_types=1);


use Joomla\CMS\Factory;
use Joomla\CMS\Layout\LayoutHelper;

defined('_JEXEC') or die;

$app    = Factory::getApplication();
$itemId = $app->input->getInt('Itemid', 0);

$overview = $this->overview;
?>

<div class="com-jschedule__content">

    <?= LayoutHelper::render(
        'schedule.daily_hints',
        [
            'dailyHints' => $overview->dailyHints,
        ]
    ); ?>

    <?= LayoutHelper::render(
        'schedule.lessons',
        [
            'lessons' => $overview->lessons,
            'updated_at' => $overview->lastUpdates['lesson_update']
        ]
    ); ?>

    <?= LayoutHelper::render(
        'schedule.supervisions',
        [
            'supervisions' => $overview->supervisions,
            'updated_at' => $overview->lastUpdates['supervision_update']
        ]
    ); ?>

</div>