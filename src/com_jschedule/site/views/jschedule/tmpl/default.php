<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

require_once(JPATH_COMPONENT . "/views/jschedule/MustacheFactory.php");

$mustache   = new Mustache_Engine(array('entity_flags' => ENT_QUOTES));
$hint_tpl   = MustacheFactory::getHintTemplate();
$schedule_tpl = MustacheFactory::getScheduleTemplate();
?>

<link rel="stylesheet" href="https://npmcdn.com/flatpickr/dist/flatpickr.min.css">
<script src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>
<h1><?= htmlspecialchars($this->title) ?></h1>

<div class="calendar-container">
    <input class=flatpickr type=text placeholder="Select Date.." />
    <input id="token" type="hidden" name="<?= JSession::getFormToken() ?>" value="1" />
</div>
<div id="hint" class="hint-container">
    <?php echo $mustache->render($hint_tpl, array('data' => $this->data)); ?>
</div>
<form id="adminForm" method="post" name="adminForm">
    <div class="flex-container heading">
        <div class="c1">!</div>
        <div class="c2">Lehrer</div>
        <div class="c3">Std.</div>
        <div class="c4">Kurs</div>
        <div class="c5">Vertretung</div>
        <div class="c6">Fach</div>
        <div class="c7">Raum</div>
        <div class="c8">Hinweise</div>
    </div>
    <div id="schedule" class="schedule-container">
        <?php echo $mustache->render($schedule_tpl, array('data' => $this->data)); ?>
    </div>
    <input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
    <input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />
</form>