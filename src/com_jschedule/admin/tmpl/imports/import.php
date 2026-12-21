<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */


defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->document->getWebAssetManager();
$wa->registerAndUseScript('com_jschedule.import', 'com_jschedule/import.js', [], ['defer' => true]);

$enableToday = $this->policy->protectPast;
?>

<form
    action="<?= Route::_('index.php?option=com_jschedule') ?>"
    method="post"
    name="adminForm"
    id="adminForm"
    enctype="multipart/form-data">

    <div class="alert alert-info">
        <?= Text::_('COM_JSCHEDULE_IMPORT_FORMAT') ?>
        <ul>
            <li><code>date.txt</code></li>
            <li><code>time.txt</code></li>
            <li><code>lesson.txt</code></li>
            <li><code>class.txt</code></li>
            <li><code>subject.txt</code></li>
            <li><code>room.txt</code></li>
            <li><code>teacher.txt</code></li>
            <li><code>supervision.txt</code></li>
            <li><code>corridor.txt</code></li>
        </ul>
    </div>

    <div class="mb-3 form-check">
        <input
            type="checkbox"
            <?= !$enableToday ? 'readonly disabled' : ''; ?>
            class="form-check-input"
            name="update_today"
            id="update_today"
            value="1">
        <label class="form-check-label" for="update_today">
            <?= Text::_('COM_JSCHEDULE_IMPORT_UPDATE_TODAY'); ?>
        </label>
        <div id="update_today_warning" class="form-text text-danger d-none">
            <?= Text::_('COM_JSCHEDULE_IMPORT_UPDATE_TODAY_WARNING'); ?>
        </div>
    </div>

    <div class="mb-3">

        <label class="form-label" for="zip_file">

            <?= Text::_('COM_JSCHEDULE_IMPORT_ZIP_FILE'); ?>

        </label>

        <input
            type="file"
            class="form-control"
            id="zip_file"
            name="zip_file"
            accept=".zip"
            required>

    </div>

    <input type="hidden" name="task" value="imports.upload" />

    <?= HTMLHelper::_('form.token'); ?>

</form>
