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
?>

<link rel="stylesheet" href="https://npmcdn.com/flatpickr/dist/flatpickr.min.css">
<script src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>
<h1><?php echo $this->title; ?></h1>

<br><br>

<input class=flatpickr type=text placeholder="Select Date..">

<div id="searchmap">
    <?php echo '<input id="token" type="hidden" name="' . JSession::getFormToken() . '" value="1" />'; ?>
    <button type="button" class="btn btn-primary" onclick="searchHere();">
        <?php echo JText::_('COM_HELLOWORLD_SEARCH_HERE_BUTTON') ?>
    </button>
    <div id="searchresults">
    </div>
</div>


<div class="flex-container heading">
    <div class="c1">&nbsp;</div>
    <div class="c2">Lehrer</div>
    <div class="c3">Std.</div>
    <div class="c4">Kurs</div>
    <div class="c5">Vertretung</div>
    <div class="c6">Fach</div>
    <div class="c7">Raum</div>
</div>

<?php foreach ($this->schedule as $row) : ?>
    <div class="flex-container">
        <div class="dot <?= $row->important ? 'new' : '' ?>">&nbsp;</div>
        <div class="c2 js_tooltip">
            <?= htmlentities($row->teacher_token) ?>
            <?php if (!empty($row->teacher_long)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->teacher_long) ?></span>
            <?php endif ?>
        </div>
        <div class="c3 js_tooltip">
            <?= $row->hour ?>
            <?php if (!empty($row->block)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->block) . '. Block' ?></span>
            <?php endif ?>
        </div>
        <div class="c4 js_tooltip">
            <?= htmlentities($row->class_token) ?>
            <?php if (!empty($row->class_long)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->class_long) ?></span>
            <?php endif ?>
        </div>
        <div class="c5 js_tooltip">
            <?= htmlentities($row->substitute_token) ?>
            <?php if (!empty($row->substitute_long)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->substitute_long) ?></span>
            <?php endif ?>
        </div>
        <div class="c6 js_tooltip">
            <?= htmlentities($row->lesson_token) ?>
            <?php if (!empty($row->lesson_long)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->lesson_long) ?></span>
            <?php endif ?>
        </div>
        <div class="c7 js_tooltip">
            <?= htmlentities($row->room_token) ?>
            <?php if (!empty($row->room_long)) : ?>
                <span class="js_tooltiptext"><?= htmlentities($row->room_long) ?></span>
            <?php endif ?>
        </div>
    </div>
<?php endforeach ?>

<hr>

<div class="flex-container">
    <div class="dot new">&nbsp;</div>
    <div class="c2">Brandner</div>
    <div class="c3">1./2. Std.</div>
    <div class="c4">9/5DE</div>
    <div class="c5">Aufgaben für die selbstständige Arbeit zu Hause</div>
    <div class="c6">DE</div>
</div>

<div class="flex-container">
    <div class="dot">&nbsp;</div>
    <div class="c2">&nbsp;</div>
    <div class="c3">5./6. Std.</div>
    <div class="c4">8/4EN</div>
    <div class="c5">Herr Brandt</div>
    <div class="c6">EN</div>
    <div class="c7">0.15</div>
</div>

<div class="flex-container">
    <div class="dot">&nbsp;</div>
    <div class="c2">&nbsp;</div>
    <div class="c3">7./8. Std.</div>
    <div class="c4">9/5EVA, XX</div>
    <div class="c5">EVA selbstständig zu Hause</div>
</div>

<hr>