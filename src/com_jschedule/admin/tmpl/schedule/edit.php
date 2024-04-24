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
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('jquery.framework');
$this->document->getWebAssetManager()->useScript('form.validate');
?>
<form id="adminForm"
    action="<?php echo Route::_('index.php?option=com_jschedule&layout=edit&id=' . (int) $this->item->id); ?>"
    method="post" name="adminForm" class="form-validate">
    <div class="form-horizontal">
        <fieldset class="adminform">
            <legend><?php echo Text::_('COM_JSCHEDULE_SCHEDULE_DETAILS'); ?></legend>
            <div class="row-fluid">
                <div class="span10">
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
    <input type="hidden" name="task" value="schedule.edit" />
    <?php echo HtmlHelper::_('form.token'); ?>
    <?php echo HTMLHelper::_('script', Uri::root() . $this->script, array('version' => 'auto')); ?>
    <?php echo HTMLHelper::_('script', Uri::root() . 'administrator/components/com_jschedule/tmpl/schedule/submitbutton.js', array('version' => 'auto')); ?>
</form>