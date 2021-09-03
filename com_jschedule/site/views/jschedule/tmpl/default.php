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

<h1><?php echo $this->title; ?></h1>

<div class="flex-container heading">
    <div class="c1">&nbsp;</div>
    <div class="c2">Lehrer</div>
    <div class="c3">Std.</div>
    <div class="c4">Kurs</div>
    <div class="c5">Vertretung</div>
    <div class="c6">Fach</div>
    <div class="c7">Raum</div>
</div>

<?php foreach ($this->schedule as $row) { ?>
    <div class="flex-container">
        <div class="dot <?= $row->important?'new':'' ?>">&nbsp;</div>
        <div class="c2"><?= htmlentities($row->teacher_token) ?></div>
        <div class="c3"><?= $row->hour ?></div>
        <div class="c4"><?= htmlentities($row->class_token) ?></div>
        <div class="c5"><?= htmlentities($row->substitute_token) ?></div>
        <div class="c6"><?= htmlentities($row->lesson_token) ?></div>
        <div class="c7"><?= htmlentities($row->room_token) ?></div>
    </div>

<?php } ?>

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