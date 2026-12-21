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

?>

<form
    action="<?= Route::_('index.php?option=com_jschedule') ?>"
    method="post"
    id="adminForm">
    <div class="alert alert-warning">
        <?= Text::_('COM_JSCHEDULE_CLEANUP_WARNING'); ?>
    </div>

    <div class="control-group">
        <label for="cutoff_date" class="form-label">
            <?= Text::_('COM_JSCHEDULE_CLEANUP_DATE'); ?>
        </label>

        <input
            type="date"
            id="cutoff_date"
            name="cutoff_date"
            class="form-control"
            value="<?= htmlspecialchars($this->defaultCutoffDate, ENT_QUOTES) ?>"
            required>
    </div>

    <input
        type="hidden"
        name="task"
        value="cleanup.executeCleanup">

    <?= HTMLHelper::_('form.token'); ?>
</form>