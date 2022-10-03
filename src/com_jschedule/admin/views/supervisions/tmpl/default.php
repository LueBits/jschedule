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

?>

<form action="index.php?option=com_jschedule&view=supervisions" method="post" id="adminForm" name="adminForm">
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
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_TEACHER_TOKEN', 'teacher_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_TEACHER_SURNAME', 'teacher_surname', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_SUB_TEACHER_TOKEN', 'sub_teacher_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_SUB_TEACHER_SURNAME', 'sub_teacher_surname', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_HOUR', 'hour', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_HOUR_LABEL', 'hour_label', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_CORRIDOR_TOKEN', 'corridor_token', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_CORRIDOR_LONG', 'corridor_long', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_LAST_CHANGE', 'changed_at', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_CREATED', 'created_at', $this->sortDirection, $this->sortColumn) ?></th>
          <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $this->sortDirection, $this->sortColumn) ?></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="6">
            <?= $this->pagination->getListFooter(); ?>
          </td>
        </tr>
      </tfoot>
      <tbody>
        <?php if (!empty($this->items)) : ?>
          <?php foreach ($this->items as $i => $row) :
            $link = JRoute::_('index.php?option=com_jschedule&task=supervision.edit&id=' . $row->id);
          ?>
            <tr>
              <td><?= $this->pagination->getRowOffset($i) ?></td>
              <td><?= JHtml::_('grid.id', $i, $row->id) ?></td>
              <td>
                <?php
                if (!empty($row->date)) {
                  $date = date_create($row->date);
                  echo JHTML::_('link', $link, date_format($date, "d.m.Y"), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?= JHTML::_('link', $link, htmlspecialchars($row->teacher_token), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT'))) ?>
              </td>
              <td>
                <?php
                if (!empty($row->teacher_surname)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->teacher_surname), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->sub_teacher_token)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->sub_teacher_token), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->sub_teacher_surname)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->sub_teacher_surname), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?= JHTML::_('link', $link, htmlspecialchars($row->hour), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT'))) ?>
              </td>
              <td>
                <?= JHTML::_('link', $link, htmlspecialchars($row->hour_label), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT'))); ?>
              </td>
              <td>
                <?= JHTML::_('link', $link, htmlspecialchars($row->corridor_token), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT'))) ?>
              </td>
              <td>
                <?php
                if (!empty($row->corridor_long)) {
                  echo JHTML::_('link', $link, htmlspecialchars($row->corridor_long), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->changed_at)) {
                  $date = date_create($row->changed_at);
                  echo JHTML::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td>
                <?php
                if (!empty($row->created_at)) {
                  $date = date_create($row->created_at);
                  echo JHTML::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => JText::_('COM_JSCHEDULE_SUPERVISIONS_EDIT')));
                } else {
                  echo '&nbsp;';
                }
                ?>
              </td>
              <td><?= JHtml::_('jgrid.published', $row->published, $i, 'vision.', true, 'cb') ?></td>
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