<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

HTMLHelper::_('jquery.framework');
$this->document->getWebAssetManager()->useScript('form.validate');
?>
<form action="index.php?option=com_jschedule&view=schedules" method="GET" id="adminForm" name="adminForm">

    <input type="hidden" name="task" value="" />
    <?= HTMLHelper::_('form.token') ?>
</form>