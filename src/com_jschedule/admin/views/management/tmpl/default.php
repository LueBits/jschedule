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

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

HTMLHelper::_('formbehavior.chosen', 'select');
?>

<div class="col-md-12">
  <div class="row-fluid">
    <div class="col-md-12">
      <div class="accordion accordion-flush" id="accordionFlushExample">
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-headingOne">
            <button class="accordion-button text-primary collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
              <?= Text::_('COM_JSCHEDULE_UPLOAD_TITLE') ?>
            </button>
          </h2>
          <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <form name="upload" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=upload&task=upload.process" method="POST">
                <input type="hidden" name="MAX_FILE_SIZE" value="30000" />

                <!-- File input field -->
                <p><?= Text::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_SELECT_FILE') ?></p>
                <input type="file" class="btn btn-primary" id="file_upload" name="file_upload" /> <!-- oninput="return fileValidation(event)" /> -->
                <input type="submit" disabled class="btn btn-secondary" id="upload_button" name="upload_button" value="<?= Text::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_START') ?>">
                <script>
                  file_upload.oninput = function() {
                    upload_button.disabled = false;
                  };
                </script>
              </form>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-headingTwo">
            <button class="accordion-button text-danger collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
              <?= Text::_('COM_JSCHEDULE_CLEANUP_TITLE') ?>
            </button>
          </h2>
          <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <form name="clear" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=cleanup&task=cleanup.process" method="POST">
                <input type="hidden" name="MAX_FILE_SIZE" value="30000" />
                <label for="del_date"><?= Text::_('COM_JSCHEDULE_SCHEDULES_CLEAR_DATE') ?></label>
                <input type="date" name="del_date" max="<?= $this->delDateMax ?>" id="del_date">
                <input type="submit" disabled class="btn btn-secondary" id="clear_button" name="clear_button" value="<?= Text::_('COM_JSCHEDULE_SCHEDULES_CLEAR') ?>">
                <script>
                  del_date.oninput = function() {
                    clear_button.disabled = false;
                  };
                </script>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<form action="index.php?option=com_jschedule&view=schedules" method="post" id="adminForm" name="adminForm">
  <div id="j-main-container" class="col-md-12">
    <div class="row-fluid">
      <div class="col-md-12">
      </div>
    </div>

    <input type="hidden" name="task" value="" />
    <?= HTMLHelper::_('form.token') ?>
  </div>
</form>