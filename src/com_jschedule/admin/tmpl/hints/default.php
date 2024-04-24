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
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Lenne\Component\JSchedule\Administrator\Helper\Utils;
use Lenne\Component\JSchedule\Administrator\View\Schedules\HtmlView;

/** @var HtmlView $this */
$user      = Factory::getApplication()->getIdentity();
$userId    = $user->get('id');
$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));

/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->getDocument()->getWebAssetManager();
$wa->useScript('keepalive')
  ->useScript('table.columns')
  ->useScript('multiselect');

// require_once(JPATH_COMPONENT_ADMINISTRATOR . "/helpers/utils.php");

HTMLHelper::_('formbehavior.chosen', 'select');

?>
<form action="index.php?option=com_jschedule&view=hints" method="post" id="adminForm" name="adminForm">
  <div class="row">
    <div class="col-md-12">
      <div id="j-main-container" class="j-main-container">
        <?php
        // Search tools bar
        echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]);
        ?>
        <?php if (empty($this->items)) : ?>
          <div class="alert alert-info">
            <span class="icon-info-circle" aria-hidden="true"></span><span class="visually-hidden"><?php echo Text::_('INFO'); ?></span>
            <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
          </div>
        <?php else : ?>
          <table class="table" id="scheduleList">
            <caption class="visually-hidden">
              <?php echo Text::_('COM_JSCHEDULE_SCHEDULES_DESCRIPTION'); ?>
              <span id="orderedBy"><?php echo Text::_('JGLOBAL_SORTED_BY'); ?> </span>,
              <span id="filteredBy"><?php echo Text::_('JGLOBAL_FILTERED_BY'); ?></span>
            </caption>
            <thead>
              <tr>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo Text::_('COM_JSCHEDULE_NUM'); ?></th>
                <td class="w-1 text-center">
                  <?php echo HTMLHelper::_('grid.checkall') ?>
                </td>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo HTMLHelper::_('searchtools.sort', 'COM_JSCHEDULE_DATE', 'date', $listDirn, $listOrder, null, 'asc', 'JGRID_HEADING_ORDERING', 'icon-sort'); ?>
                </th>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo HTMLHelper::_('searchtools.sort', 'COM_JSCHEDULE_HINTS', 'hints', $listDirn, $listOrder); ?>
                </th>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_LAST_CHANGE', 'changed_at', $listDirn, $listOrder); ?>
                </th>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_CREATED', 'created_at', $listDirn, $listOrder); ?>
                </th>
                <th scope="col" class="w-1 text-center d-none d-md-table-cell">
                  <?php echo HTMLHelper::_('grid.sort', 'COM_JSCHEDULE_PUBLISHED', 'published', $listDirn, $listOrder); ?>
                </th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($this->items as $i => $row) :
                $link = Route::_('index.php?option=com_jschedule&task=hint.edit&id=' . $row->id);
              ?>
                <tr>
                  <td class="text-center d-none d-md-table-cell"><?= $this->pagination->getRowOffset($i) ?></td>
                  <td class="text-center d-none d-md-table-cell"><?= HTMLHelper::_('grid.id', $i, $row->id) ?></td>
                  <td class="text-center d-none d-md-table-cell">
                    <?php
                    if (!empty($row->date)) {
                      $date = date_create($row->date);
                      echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                    } else {
                      echo '&nbsp;';
                    }
                    ?>
                  </td>
                  <td class="text-center d-none d-md-table-cell">
                    <?php
                    if (!empty($row->hints)) {
                      echo HTMLHelper::_('link', $link, Utils::shortenHint($row->hints, 20), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                    } else {
                      echo '&nbsp;';
                    }
                    ?>
                  </td>
                  <td class="text-center d-none d-md-table-cell">
                    <?php
                    if (!empty($row->changed_at)) {
                      $date = date_create($row->changed_at);
                      echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                    } else {
                      echo '&nbsp;';
                    }
                    ?>
                  </td>
                  <td class="text-center d-none d-md-table-cell">
                    <?php
                    if (!empty($row->created_at)) {
                      $date = date_create($row->created_at);
                      echo HTMLHelper::_('link', $link, date_format($date, "d.m.Y H:i:s"), array('title' => Text::_('COM_JSCHEDULE_HINTS_EDIT')));
                    } else {
                      echo '&nbsp;';
                    }
                    ?>
                  </td>
                  <td class="text-center d-none d-md-table-cell">
                    <?php echo HTMLHelper::_('jgrid.published', $row->published, $i, 'hints.', true, 'cb'); ?>
                  </td>
                </tr>
              <?php endforeach ?>

            </tbody>
          </table>

          <?php // Load the pagination.
          ?>
          <?php echo $this->pagination->getListFooter(); ?>
        <?php endif; ?>

        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">
        <?php echo HTMLHelper::_('form.token'); ?>
      </div>
    </div>
  </div>
</form>

  <!-- <input type="hidden" name="task" value="" />
  <input type="hidden" name="boxchecked" value="0" />
  <input type="hidden" name="filter_order" value="<?php echo $this->sortColumn; ?>" />
  <input type="hidden" name="filter_order_Dir" value="<?php echo $this->sortDirection; ?>" />
  <?= HTMLHelper::_('form.token') ?>
</div>
</form> -->