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
JHtml::_('behavior.formvalidator');
?>
<form action="<?php echo JRoute::_('index.php?option=com_jschedule&layout=edit&id=' . (int) $this->item->id); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
    <div class="form-horizontal">
        <fieldset class="adminform">
            <legend><?php echo JText::_('COM_JSCHEDULE_SCHEDULE_DETAILS'); ?></legend>
            <div class="row-fluid">
                <div class="span10">
                    <?php
                    foreach ($this->form->getFieldset() as $field) {
                        echo $field->renderField();
                    }
                    ?>
                </div>
            </div>
        </fieldset>
    </div>
    <input type="hidden" name="task" value="schedule.edit" />
    <?= JHtml::_('form.token'); ?>
    <?= JHtml::_('script', Juri::root() . $this->script, array('version' => 'auto')); ?>
    <?= JHtml::_('script', Juri::root() . 'administrator/components/com_jschedule/views/schedule/submitbutton.js', array('version' => 'auto')); ?>
</form>