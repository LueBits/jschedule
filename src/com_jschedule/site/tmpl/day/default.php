<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

/**
 * @var \Lenne\Component\JSchedule\Site\View\Day\HtmlView $this
 */

$wa = $this->getDocument()->getWebAssetManager();
$wa->useStyle('com_jschedule.site')
    ->useScript('com_jschedule.site');

$overview = $this->overview;

?>
<header class="com-jschedule__header">

    <h1 class="com-jschedule__title">
        <?= Text::_('COM_JSCHEDULE_DAYOVERVIEW_TITLE'); ?>
    </h1>

</header>

<div class="com-jschedule">
    <?= LayoutHelper::render(
        'schedule.date_selector',
        [
            'date' => $overview->date,
        ]
    ); ?>

    <main class="com-jschedule__content">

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
            ]
        ); ?>

        <?= LayoutHelper::render(
            'schedule.supervisions',
            [
                'supervisions' => $overview->supervisions,
            ]
        ); ?>

    </main>

</div>