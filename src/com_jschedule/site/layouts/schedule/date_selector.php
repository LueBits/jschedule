<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

/**
 * @var array $displayData
 */

$date = $displayData['date'];
$itemId = $displayData['itemId'];

?>

<section class="com-jschedule__date-selector">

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
            Anzeigen
        </button>

        <input type="hidden" name="Itemid" value="<?= $itemId; ?>">

        <?= HTMLHelper::_('form.token'); ?>
    </form>

</section>