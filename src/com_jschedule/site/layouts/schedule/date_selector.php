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

/**
 * @var array $displayData
 */

$date = $displayData['date'];
$itemId = $displayData['itemId'];

?>

<div class="com-jschedule__date-selector">

    <form
        action="<?= Route::_('index.php?option=com_jschedule&view=day'); ?>"
        method="get"
        class="com-jschedule__date-form"
        data-jschedule-date-form>

        <input
            type="hidden"
            name="option"
            value="com_jschedule">

        <input
            type="hidden"
            name="view"
            value="day">

        <input
            type="date"
            name="date"
            value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8'); ?>"
            class="form-control"
            data-jschedule-date-input>

        <button
            type="submit"
            class="btn btn-primary">
            <?= Text::_('COM_JSCHEDULE_SHOW'); ?>
        </button>

        <input type="hidden" name="Itemid" value="<?= $itemId; ?>">

        <?= HTMLHelper::_('form.token'); ?>
    </form>

</div>