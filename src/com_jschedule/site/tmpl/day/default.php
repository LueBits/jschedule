<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

/**
 * @var \Lenne\Component\JSchedule\Site\View\Day\HtmlView $this
 */

$wa = $this->getDocument()->getWebAssetManager();

$wa->useStyle('com_jschedule.site')
    ->useScript('com_jschedule.site');

$overview = $this->overview;

?>

<div class="com-jschedule">

    <?php require __DIR__ . '/_header.php'; ?>

    <?php require __DIR__ . '/_date_selector.php'; ?>

    <main class="com-jschedule__content">

        <?php require __DIR__ . '/_daily_hints.php'; ?>

        <?php require __DIR__ . '/_lessons.php'; ?>

        <?php require __DIR__ . '/_supervisions.php'; ?>

    </main>

</div>