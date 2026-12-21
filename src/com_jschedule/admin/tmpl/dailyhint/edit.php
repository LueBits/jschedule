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
use Joomla\CMS\Router\Route;

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

?>

<form
    action="<?= Route::_('index.php?option=com_jschedule'); ?>"
    method="post"
    name="adminForm"
    id="adminForm">

    <?php foreach ($this->form->getFieldset() as $field) : ?>
        <?= $field->renderField(); ?>
    <?php endforeach; ?>

    <input type="hidden" name="task" value="dailyhint.save" />
    <input type="hidden" name="id" value="<?= $this->item->id ?>" />

    <?= HTMLHelper::_('form.token'); ?>

</form>