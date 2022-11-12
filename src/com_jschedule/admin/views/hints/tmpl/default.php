<?php

use Joomla\CMS\Version;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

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

HTMLHelper::_('formbehavior.chosen', 'select');

?>

<form action="index.php?option=com_jschedule&view=hints" method="post" id="adminForm" name="adminForm">
  <?php if (Version::MAJOR_VERSION == 3) : ?>
    <div id="j-sidebar-container" class="col-md-2">
      <?php echo JHtmlSidebar::render(); ?>
    </div>
    <div id="j-main-container" class="col-md-10">
  <?php else : ?>
      <div id="j-main-container" class="col-md-12">
  <?php endif; ?>
      <table class="table table-striped table-hover">
        <caption><?= Text::_('COM_JSCHEDULE_SCHEDULES_DESCRIPTION') ?></caption>
        <thead>
          <tr>
            <th scope="col"><?= Text::_('COM_JSCHEDULE_NUM') ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.checkall') ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_DATE', 'date', $this->sortDirection, $this->sortColumn) ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_HINTS', 'hints', $this->sortDirection, $this->sortColumn) ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_LAST_CHANGE', 'changed_at', $this->sortDirection, $this->sortColumn) ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_CREATED', 'created_at', $this->sortDirection, $this->sortColumn) ?></th>
            <th scope="col"><?= HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $this->sortDirection, $this->sortColumn) ?></th>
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
              $link = Route::_('index.php?option=com_jschedule&task=hint.edit&id=' . $row->id);
            ?>
              <tr>
                <td><?= $this->pagination->getRowOffset($i) ?></td>
                <td><?= HTMLHelper::_('grid.id', $i, $row->id) ?></td>
                <td>
                  <?php
                  if (!empty($row->date)) {
                    $date = date_create($row->date);
                    echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                  } else {
                    echo '&nbsp;';
                  }
                  ?>
                </td>
                <td>
                  <?php
                  if (!empty($row->hints)) {
                    echo HTMLHelper::_('link', $link, shortenHint($row->hints, 20), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                  } else {
                    echo '&nbsp;';
                  }
                  ?>
                </td>
                <td>
                  <?php
                  if (!empty($row->changed_at)) {
                    $date = date_create($row->changed_at);
                    echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                  } else {
                    echo '&nbsp;';
                  }
                  ?>
                </td>
                <td>
                  <?php
                  if (!empty($row->created_at)) {
                    $date = date_create($row->created_at);
                    echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                  } else {
                    echo '&nbsp;';
                  }
                  ?>
                </td>
                <td><?= HTMLHelper::_('jgrid.published', $row->published, $i, 'hints.', true, 'cb') ?></td>
              </tr>
            <?php endforeach ?>
          <?php endif ?>
        </tbody>
      </table>
      <input type="hidden" name="task" value="" />
      <input type="hidden" name="boxchecked" value="0" />
      <input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
      <input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />
      <?= HTMLHelper::_('form.token') ?>
      </div>
</form>