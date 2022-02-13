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

$listOrder = $this->escape($this->filter_order);
$listDirn  = $this->escape($this->filter_order_Dir);
?>
<div class="modal hide fade" id="collapseModal">
  <div class="modal-header">
    <button type="button" role="presentation" class="close" data-dismiss="modal">x</button>
    <h3>Modal title</h3>
  </div>
  <div class="modal-body">
    <form name="upload" enctype="multipart/form-data" action="index.php?option=com_jschedule&view=upload&task=upload.process" method="POST">
      <input type="hidden" name="MAX_FILE_SIZE" value="30000" />
      <input type="file" name="file_upload" />
      <input name="upload_button" type="submit" value="<?= JText::_('COM_JSCHEDULE_SCHEDULES_UPLOAD_START') ?>">
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn" type="button" data-dismiss="modal">
      <?php echo JText::_('JCANCEL'); ?>
    </button>
  </div>
</div>
<form action="index.php?option=com_jschedule&view=schedules" method="post" id="adminForm" name="adminForm">
    <table class="table table-striped table-hover">
        <caption><?= JText::_('COM_JSCHEDULE_SCHEDULES_DESCRIPTION') ?></caption>
        <thead>
            <tr>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_NUM') ?></th>
                <th scope="col"><?= JHtml::_('grid.checkall') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_IMPORTANT') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_TEACHER_TOKEN') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_TEACHER_LONG') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_SUBSTITUTE_TOKEN') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_SUBSTITUTE_LONG') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_HOUR') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_BLOCK') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_LESSON_TOKEN') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_LESSON_LONG') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_CLASS_TOKEN') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_CLASS_LONG') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_HINTS') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_ROOM_TOKEN') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_ROOM_LONG') ?></th>
                <th scope="col"><?= JText::_('COM_JSCHEDULE_DATE') ?></th>
                <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $listDirn, $listOrder) ?></th>
                <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_ID', 'id', $listDirn, $listOrder) ?></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td colspan="5">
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
                          <input type="checkbox" name="important"
                            <?php if ($row->important) {
                    echo "checked";
                } ?>
                            readonly
                          >
                        </td>
                        <td>
                          <?= JHTML::_('link', $link, htmlspecialchars($row->teacher_token), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE'))) ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->teacher_long)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->teacher_long), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->substitute_token)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->substitute_token), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->substitute_long)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->substitute_long), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!is_null($row->hour)) {
                                echo $row->hour;
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!is_null($row->block)) {
                                echo $row->block;
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->lesson_token)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->lesson_token), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->lesson_long)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->lesson_long), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->class_token)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->class_token), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->class_long)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->class_long), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->hints)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->hints), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->room_token)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->room_token), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->room_long)) {
                                echo JHTML::_('link', $link, htmlspecialchars($row->room_long), array('title'=>JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td>
                          <?php
                            if (!empty($row->date)) {
                                echo JHTML::_('date', $row->date, "d.m.Y", false);
                            } else {
                                echo "&nbsp";
                            }
                          ?>
                        </td>
                        <td><?= JHtml::_('jgrid.published', $row->published, $i, 'schedules.', false, 'cb') ?></td>
                        <td><?= $row->id ?></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
    <input type="hidden" name="task" value="" />
    <input type="hidden" name="boxchecked" value="0" />
    <?= JHtml::_('form.token') ?>
</form>
