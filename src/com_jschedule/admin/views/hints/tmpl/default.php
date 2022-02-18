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

<form action="index.php?option=com_jschedule&view=hints" method="post" id="adminForm" name="adminForm">
  <table class="table table-striped table-hover">
    <caption><?= JText::_('COM_JSCHEDULE_SCHEDULES_DESCRIPTION') ?></caption>
    <thead>
      <tr>
        <th scope="col"><?= JText::_('COM_JSCHEDULE_NUM') ?></th>
        <th scope="col"><?= JHtml::_('grid.checkall') ?></th>
        <th scope="col"><?= JText::_('COM_JSCHEDULE_DATE') ?></th>
        <th scope="col"><?= JText::_('COM_JSCHEDULE_HINTS') ?></th>
        <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $listDirn, $listOrder) ?></th>
        <th scope="col"><?= JHtml::_('grid.sort', 'COM_JSCHEDULE_ID', 'id', $listDirn, $listOrder) ?></th>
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
          $link = JRoute::_('index.php?option=com_jschedule&task=hint.edit&id=' . $row->id);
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
              <?php
              if (!empty($row->hints)) {
                echo JHTML::_('link', $link, htmlspecialchars($row->hints), array('title' => JText::_('COM_JSCHEDULE_EDIT_SCHEDULE')));
              } else {
                echo '&nbsp;';
              }
              ?>
            </td>
            <td><?= JHtml::_('jgrid.published', $row->published, $i, 'hints.', false, 'cb') ?></td>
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