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

use Joomla\CMS\Factory;
use Joomla\CMS\Session\Session;
use Lenne\Component\JSchedule\Site\Helper\TemplateFactory;
use Joomla\CMS\Language\Text;
use Mustache\Engine as MustacheEngine;

/** @var Joomla\CMS\Application\CMSWebApplicationInterface $app */
$app = Factory::getApplication();
$verified = $app->getUserState('login.verified', 'false');
if ($verified == 'false')
{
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

$document = $app->getDocument();
/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $document->getWebAssetManager();
// Adding assets
$wa->usePreset('flatpickr');
$wa->usePreset('jschedule');

// Adding JS files
$wa->useScript("mustache");

$tparams = $this->params;
$mustache = new MustacheEngine(array('entity_flags' => ENT_QUOTES));
$hint_tpl = TemplateFactory::getHintTemplate();
$schedule_tpl = TemplateFactory::getScheduleTemplate();
$supervision_tpl = TemplateFactory::getSupervisionTemplate();
$schedule_sum_tpl  = TemplateFactory::getSumTemplate('schedule_sum');
$supervision_sum_tpl  = TemplateFactory::getSumTemplate('supervision_sum');

$wa->addInlineScript("const hint_tpl = `{$hint_tpl}`;");
$wa->addInlineScript("const schedule_tpl = `{$schedule_tpl}`;");
$wa->addInlineScript("const supervision_tpl = `{$supervision_tpl}`;");
$wa->addInlineScript("const schedule_sum_tpl = `{$schedule_sum_tpl}`;");
$wa->addInlineScript("const supervision_sum_tpl = `{$supervision_sum_tpl}`;");
?>
<script>
    let filter_date = "<?php echo $this->selectedDate; ?>";
    let filter_order = "<?php echo $this->sortColumn; ?>";
    let filter_order_dir = "<?php echo $this->sortDirection; ?>";
</script>
<link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/dark.css">
<script src="https://npmcdn.com/flatpickr/dist/flatpickr.min.js"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/de.js"></script>

<?php if ($tparams->get('show_page_heading')) : ?>
    <h1><?= $this->escape($tparams->get('page_heading') ?? $tparams->get('page_title')) ?></h1>
<?php endif; ?>

<div class="calendar-container">
    <input class=flatpickr type=text placeholder="<?= TEXT::_('COM_JSCHEDULE_SCHEDULE_SELECT_DATE_') ?>" />
    <input id="token" type="hidden" name="<?= Session::getFormToken() ?>" value="1" />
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
