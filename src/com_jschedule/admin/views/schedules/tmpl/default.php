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

require_once(JPATH_COMPONENT_ADMINISTRATOR . "/helpers/utils.php");

JHtml::_('formbehavior.chosen', 'select');
define("MAX_FILE_SIZE", "5242880");
$listOrder = $this->escape($this->filter_order);
$listDirn  = $this->escape($this->filter_order_Dir);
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
        <?php
        // Search tool bar
        echo JLayoutHelper::render('joomla.searchtools.default', array('view' => $this));
        ?>

      </div>
    </div>
    <table class="table table-striped table-hover">
      <caption><?= JText::_('COM_JSCHEDULE_SCHEDULES_DESCRIPTION') ?></caption>
      <thead>
        <tr>
          <th scope="col"><?= JText::_('COM_JSCHEDULE_NUM') ?></th>
          <th scope="col"><?= JHtml::_('grid.checkall') ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_DATE', 'date', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_IMPORTANT', 'important', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_TEACHER_TOKEN', 'teacher_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_TEACHER_SURNAME', 'teacher_surname', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_SUB_TEACHER_TOKEN', 'sub_teacher_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_SUB_TEACHER_SURNAME', 'sub_teacher_surname', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_HOUR', 'hour', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_BLOCK', 'block', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_SUBJECT_TOKEN', 'subject_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_CLASS_TOKEN', 'class_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_ROOM_TOKEN', 'room_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_HINTS', 'hints', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $listDirn, $listOrder) ?></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="19">
            <?= $this->pagination->getListFooter(); ?>
          </td>
        </tr>
      </tfoot>
      <tbody>
        <?php if (!empty($this->items)) : ?>
          <?php foreach ($this->items as $i => $row) :
            $link = JRoute::_('index.php?option=com_jschedule&task=schedule.edit&id=' . $row->id);
          ?>
            <tr>
              <td><?= $this->pagination->getRowOffset($i) ?></td>
              <td><?= JHtml::_('grid.id', $i, $row->id) ?></td>
              <td>
                <?php
                if (!empty($row->date)) {
                  echo JHTML::_('date', $row->date, "d.m.Y", false);
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <input type="checkbox" name="important" <?php if ($row->important) {
                                                          echo "checked";
                                                        } ?> readonly>
              </td>
              <td>
                <?= JHTML::_('link', $link, htmlspecialchars($row->teacher_token), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE'))) ?>
              </td>
              <td>
                <?php
                if (!empty($row->teacher_surname)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->teacher_surname), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->sub_teacher_token)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->sub_teacher_token), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->sub_teacher_surname)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->sub_teacher_surname), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!is_null($row->hour)) {
                  echo $row->hour;
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!is_null($row->block)) {
                  echo $row->block;
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->subject_token)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->subject_token), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->class_token)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->class_token), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->room_token)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->room_token), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->hints)) {
                  echo JHTML::_('link', $link, shortenHint($row->hints, 20), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <div class="btn-group">
                  <?= JHtml::_('jgrid.published', $row->published, $i, 'schedules.', true, 'cb') ?>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="boxchecked" value="0" />
    <input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
    <input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />
    <?= JHtml::_('form.token') ?>
  </div>
</form>