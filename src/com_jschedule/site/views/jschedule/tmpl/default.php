<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

$app = JFactory::getApplication();
$verified = $app->getUserState('login.verified', 'false');
if ($verified == 'false') {
    $user = $_SERVER['PHP_AUTH_USER'];
    $pass = $_SERVER['PHP_AUTH_PW'];

    $validated = array_key_exists($user, $this->validUser) && ($pass == $this->validUser[$user]);

    if (!$validated) {
        header('WWW-Authenticate: Basic realm="Vertretungsplan"');
        header('HTTP/1.0 401 Unauthorized');
    } else {
        $app->setUserState('login.verified', 'true');
        header('Refresh: 0');
    }
    die();
}

require_once(JPATH_COMPONENT . "/views/jschedule/MustacheFactory.php");
require_once(JPATH_COMPONENT . "/views/jschedule/helpers.php");

$tparams = $this->params;
$mustache = new Mustache_Engine(array('entity_flags' => ENT_QUOTES));
$hint_tpl = MustacheFactory::getHintTemplate();
$schedule_sum_tpl  = MustacheFactory::getSumTemplate('schedule_sum');
$supervision_sum_tpl  = MustacheFactory::getSumTemplate('supervision_sum');
$schedule_tpl = MustacheFactory::getScheduleTemplate();
$supervision_tpl = MustacheFactory::getSupervisionTemplate();
?>
<script type="application/javascript">
    let filter_date = "<?php echo $this->selectedDate; ?>";
    let filter_order = "<?php echo $this->sortColumn; ?>";
    let filter_order_dir = "<?php echo $this->sortDirection; ?>";
</script>
<link rel="stylesheet" type="text/css"
    href="https://npmcdn.com/flatpickr/dist/flatpickr.min.css" crossorigin="anonymous">
<link rel="stylesheet" type="text/css"
    href="https://npmcdn.com/flatpickr/dist/themes/dark.css" crossorigin="anonymous">
<script type="application/javascript" src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js" crossorigin="anonymous">
</script>
<script type="application/javascript" src="https://npmcdn.com/flatpickr/dist/l10n/de.js" crossorigin="anonymous">
</script>
<?php if ($tparams->get('show_page_heading')) : ?>
    <h1><?= $this->escape($tparams->get('page_heading') ?? $tparams->get('page_title')) ?></h1>
<?php endif; ?>

<div class="calendar-container">
    <input class=flatpickr type=text placeholder="Select Date.." />
    <input id="token" type="hidden" name="<?= JSession::getFormToken() ?>" value="1" />
</div>
<div id="hint" class="hint-container">
    <?php echo $mustache->render($hint_tpl, array('data' => $this->data)); ?>
</div>
<div id="schedule" class="schedule-container">
    <?php echo $mustache->render($schedule_tpl, array('data' => $this->data)); ?>
</div>
<div id="sum1" class="sum-container">
    <?php echo $mustache->render($schedule_sum_tpl, array('data' => $this->data)); ?>
</div>
<div id="supervision" class="supervision-container">
    <?php echo $mustache->render($supervision_tpl, array('data' => $this->data)); ?>
</div>
<div id="sum2" class="sum-container">
    <?php echo $mustache->render($supervision_sum_tpl, array('data' => $this->data)); ?>
</div>
<input type="hidden" name="filter_date" value="<?php echo $this->selectedDate; ?>" />
<input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
<input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />