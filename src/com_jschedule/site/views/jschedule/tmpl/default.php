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
require_once(JPATH_COMPONENT . "/views/jschedule/helpers.php");

$mustache   = new Mustache_Engine(array('entity_flags' => ENT_QUOTES));
$hint_tpl   = MustacheFactory::getHintTemplate();
$sum_tpl    = MustacheFactory::getSumTemplate();
$schedule_tpl = MustacheFactory::getScheduleTemplate();
$supervision_tpl = MustacheFactory::getSupervisionTemplate();
?>
<script>
    let filter_date = "<?php echo $this->selectedDate; ?>";
    let filter_order = "<?php echo $this->sortColumn; ?>";
    let filter_order_dir = "<?php echo $this->sortDirection; ?>";
</script>
<link rel="stylesheet" href="https://npmcdn.com/flatpickr/dist/flatpickr.min.css">
<script src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>
<?php if ($this->title) : ?>
    <h1><?= htmlentities($this->title) ?></h1>
<?php endif; ?>

<div class="calendar-container">
    <input class=flatpickr type=text placeholder="Select Date.." />
    <input id="token" type="hidden" name="<?= JSession::getFormToken() ?>" value="1" />
</div>
<div id="hint" class="hint-container">
    <?php echo $mustache->render($hint_tpl, array('data' => $this->data)); ?>
</div>
<div class="flex-container heading">
    <div class="c1" id="c1"><?= renderSortHeader('c1', 'important', '!') ?></div>
    <div class="c2" id="c2"><?= renderSortHeader('c2', 'teacher', 'Lehrer') ?></div>
    <div class="c3" id="c3"><?= renderSortHeader('c3', 'hour', 'Std.') ?></div>
    <div class="c4" id="c4"><?= renderSortHeader('c4', 'class', 'Kurs') ?></div>
    <div class="c5" id="c5"><?= renderSortHeader('c5', 'substitute', 'Vertretung') ?></div>
    <div class="c6" id="c6"><?= renderSortHeader('c6', 'lesson', 'Fach') ?></div>
    <div class="c7" id="c7"><?= renderSortHeader('c7', 'room', 'Raum') ?></div>
    <div class="c8" id="c8">Hinweise</div>
</div>
<div id="schedule" class="schedule-container">
    <?php echo $mustache->render($schedule_tpl, array('data' => $this->data)); ?>
</div>
<div id="supervision" class="supervision-container">
    <div class="flex-container heading">
        <div class="s1">Lehrer</div>
        <div class="s2">Zeit</div>
        <div class="s3">Vertretung</div>
        <div class="s4">Ort</div>
    </div>
    <?php echo $mustache->render($supervision_tpl, array('data' => $this->data)); ?>
</div>
<div id="sum" class="sum-container">
    <?php echo $mustache->render($sum_tpl, array('data' => $this->data)); ?>
</div>
<input type="hidden" name="filter_date" value="<?php echo $this->selectedDate; ?>" />
<input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
<input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />