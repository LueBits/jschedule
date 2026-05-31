<?php

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// TODO: Can this be removed?
// No direct access to this file
defined('_JEXEC') or die('Restricted Access');
?>
<form action="index.php?option=com_jschedule&view=schedules" method="GET" id="adminForm" name="adminForm">
    <?= $this->count ?><?= Text::_('COM_JSCHEDULE_UPLOAD_ITEMS_IMPORTED') ?>

    <input type="hidden" name="task" value="" />
    <?= HTMLHelper::_('form.token') ?>
</form>