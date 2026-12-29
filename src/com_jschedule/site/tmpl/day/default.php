<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;


$wa = $this->getDocument()->getWebAssetManager();
$wa->useStyle('com_jschedule.site')
    ->useScript('com_jschedule.site');

$app    = Factory::getApplication();
$itemId = $app->input->getInt('Itemid', 0);

// Ajax-URL SEF-kompatibel generieren
$ajaxUrl = Route::_(
    'index.php?option=com_jschedule&view=day&Itemid=' . $itemId,
    false
);

// Optionen für JavaScript bereitstellen
$this->getDocument()->addScriptOptions('jschedule', [
    'ajaxUrl' => $ajaxUrl,
    'token'   => Session::getFormToken(),
]);

/**
 * @var \LueBits\Component\JSchedule\Site\View\Day\HtmlView $this
 */

$overview = $this->overview;
$class = $this->pageClass ? ' ' . $this->escape($this->pageClass) : '';
?>

<div class="com-jschedule<?= $class ?>">

    <?php if ($this->showHeading) : ?>
        <?php $heading = $this->pageHeading ?: $this->pageTitle; ?>
        <div class="com-jschedule__heading page-header">
            <h1>
                <?= $this->escape($heading) ?>
            </h1>
        </div>
    <?php else : ?>
        <div class="com-jschedule__title page-header">
            <h1>
                <?= Text::_('COM_JSCHEDULE_DAYOVERVIEW_TITLE'); ?>
            </h1>
        </div>
    <?php endif; ?>

    <?= LayoutHelper::render(
        'schedule.date_selector',
        [
            'date' => $overview->date,
            'itemId' => $itemId,
        ]
    ); ?>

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

</div>