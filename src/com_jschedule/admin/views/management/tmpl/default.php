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

JHtml::_('formbehavior.chosen', 'select');
define("MAX_FILE_SIZE", "5242880");

?>
<div class="modal hide fade" id="uploadModal">
  <div class="modal-header">
    <button type="button" role="presentation" class="close" data-dismiss="modal">x</button>
    <h3><?= JText::_('COM_JSCHEDULE_UPLOAD_TITLE') ?></h3>
  </div>
  <div class="modal-body">
    <form name="upload" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=upload&task=upload.process" method="POST">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_FILE_SIZE ?>" />
      <input type="file" id="file_upload" name="file_upload" />
      <input type="submit" id="upload_button" name="upload_button" disabled value="<?= JText::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_START') ?>">
      <script type="application/javascript">
        file_upload.oninput = function() {
          upload_button.disabled = false;
        };
      </script>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn" type="button" data-dismiss="modal">
      <?= JText::_('JCANCEL') ?>
    </button>
  </div>
</div>
<div class="modal hide fade" id="cleanupModal">
  <div class="modal-header">
    <button type="button" role="presentation" class="close" data-dismiss="modal">x</button>
    <h3><?= JText::_('COM_JSCHEDULE_CLEANUP_TITLE') ?></h3>
  </div>
  <div class="modal-body">
    <form name="clear" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=cleanup&task=cleanup.process" method="POST">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_FILE_SIZE ?>" />
      <label for="del_date"><?= JText::_('COM_JSCHEDULE_SCHEDULES_CLEAR_DATE') ?></label>
      <input type="date" name="del_date" max="<?= $this->delDateMax ?>" id="del_date">
      <input type="submit" id="clear_button" name="clear_button" disabled value="<?= JText::_('COM_JSCHEDULE_SCHEDULES_CLEAR') ?>">
      <script type="application/javascript">
        del_date.oninput = function() {
          clear_button.disabled = false;
        };
      </script>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn" type="button" data-dismiss="modal">
      <?= JText::_('JCANCEL') ?>
    </button>
  </div>
</div>
<form action="index.php?option=com_jschedule&view=schedules" method="post" id="adminForm" name="adminForm">
  <div id="j-sidebar-container" class="span2">
    <?php echo JHtmlSidebar::render(); ?>
  </div>
  <div id="j-main-container" class="span10">
    <div class="row-fluid">
      <div class="span12">

      </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?= JHtml::_('form.token') ?>
  </div>
</form>