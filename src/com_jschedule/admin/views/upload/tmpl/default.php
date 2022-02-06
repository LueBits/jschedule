<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted Access');
echo "template";
?>
<form action="index.php?option=com_jschedule&view=schedules" method="GET" id="adminForm" name="adminForm">

    <input type="hidden" name="task" value="" />

    <?= JHtml::_('form.token') ?>
</form>
