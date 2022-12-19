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

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Version;

HTMLHelper::_('formbehavior.chosen', 'select');

$user = Factory::getUser();

if (
  $user->authorise('core.create', 'com_jschedule')
  && $user->authorise('core.edit', 'com_jschedule')
) : ?>
  <?php echo HTMLHelper::_(
    'bootstrap.renderModal',
    'collapseModal',
    [
      'title' => Text::_('COM_JSCHEDULE_UPLOAD_TITLE'),
      'footer' => $this->loadTemplate('batch_footer')
    ],
    $this->loadTemplate('batch_body')
  ); ?>
<?php endif; ?>

<div class="modal hide fade" id="uploadModal">
  <div class="modal-header">
    <button type="button" role="presentation" class="close" data-dismiss="modal">x</button>
    <h3><?= Text::_('COM_JSCHEDULE_UPLOAD_TITLE') ?></h3>
  </div>
  <div class="modal-body">
    <form name="upload" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=upload&task=upload.process" method="POST">
      <input type="hidden" name="MAX_FILE_SIZE" value="30000" />

      <!-- File input field -->
      <p><?= Text::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_SELECT_FILE') ?></p>
      <input type="file" id="file_upload" name="file_upload" /> <!-- oninput="return fileValidation(event)" /> -->
      <input type="submit" id="upload_button" name="upload_button" value="<?= Text::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_START') ?>">
      <!-- <script>
        file_upload.oninput = function() {
          upload_button.disabled = false;
        };
      </script> -->
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn" type="button" data-dismiss="modal">
      <?= Text::_('JCANCEL') ?>
    </button>
  </div>
</div>
<div class="modal hide fade" id="cleanupModal">
  <div class="modal-header">
    <button type="button" role="presentation" class="close" data-dismiss="modal">x</button>
    <h3><?= Text::_('COM_JSCHEDULE_CLEANUP_TITLE') ?></h3>
  </div>
  <div class="modal-body">
    <form name="clear" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=cleanup&task=cleanup.process" method="POST">
      <input type="hidden" name="MAX_FILE_SIZE" value="30000" />
      <label for="del_date"><?= Text::_('COM_JSCHEDULE_SCHEDULES_CLEAR_DATE') ?></label>
      <input type="date" name="del_date" max="<?= $this->delDateMax ?>" id="del_date">
      <input type="submit" id="clear_button" name="clear_button" disabled value="<?= Text::_('COM_JSCHEDULE_SCHEDULES_CLEAR') ?>">
      <script>
        del_date.oninput = function() {
          clear_button.disabled = false;
        };
      </script>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn" type="button" data-dismiss="modal">
      <?= Text::_('JCANCEL') ?>
    </button>
  </div>
</div>
<form action="index.php?option=com_jschedule&view=schedules" method="post" id="adminForm" name="adminForm">
  <?php if (Version::MAJOR_VERSION == 3) : ?>
    <div id="j-sidebar-container" class="col-md-2">
      <?php echo JHtmlSidebar::render(); ?>
    </div>
    <div id="j-main-container" class="col-md-10">
    <?php else : ?>
      <div id="j-main-container" class="col-md-12">
      <?php endif; ?>
      <div class="row-fluid">
        <div class="col-md-12">

        </div>
      </div>

      <input type="hidden" name="task" value="" />
      <?= HTMLHelper::_('form.token') ?>
      </div>
</form>