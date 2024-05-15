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
<form id="adminForm" name="upload" action="<?php echo Route::_('index.php?option=com_jschedule&view=import&task=import.upload'); ?>" method="POST" enctype="multipart/form-data">
    <div class="form-horizontal">
        <fieldset class="adminform">
            <legend><?php echo Text::_('COM_JSCHEDULE_SCHEDULE_DETAILS'); ?></legend>
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $this->form->renderFieldset('details');
                    foreach ($this->form->getFieldset() as $field) {
                        echo $field->renderField();
                    }
                    ?>
                </div>
            </div>
        </fieldset>
    </div>
    <?php echo HTMLHelper::_('form.token'); ?>
    <input type="hidden" name="task" value="import.edit" />
</form>