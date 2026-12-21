<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */


defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <form action="index.php?option=com_jschedule&view=imports" method="post" name="adminForm" id="adminForm">

                <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this, 'options' => ['activeOrder' => $this->listOrder, 'activeDirection' => $this->listDirn]]); ?>

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead>

                            <tr>
                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_STARTED_AT'); ?>
                                </th>

                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_DURATION'); ?>
                                </th>

                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_CREATED_BY'); ?>
                                </th>

                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_STATUS'); ?>
                                </th>

                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_ENTRIES'); ?>
                                </th>

                                <th>
                                    <?= Text::_('COM_JSCHEDULE_IMPORT_SOURCE_FILE'); ?>
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (empty($this->items)) : ?>

                                <tr>
                                    <td colspan="6">
                                        <?= Text::_('COM_JSCHEDULE_NO_IMPORTS'); ?>
                                    </td>
                                </tr>

                            <?php else : ?>

                                <?php foreach ((array) $this->items as $i => $item) : ?>

                                    <tr>

                                        <td>
                                            <?= HTMLHelper::_('date', $item->started_at, Text::_('DATE_FORMAT_LC6')) ?>
                                        </td>

                                        <td>
                                            <?= $this->escape($item->duration ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?= $this->escape($item->created_by ?? '-'); ?>
                                        </td>

                                        <td>

                                            <?php if ($item->status === 'success') : ?>

                                                <span class="badge bg-success">
                                                    <?= $this->escape($item->status); ?>
                                                </span>

                                            <?php elseif ($item->status === 'warning') : ?>

                                                <span class="badge bg-warning text-dark">
                                                    <?= $this->escape($item->status); ?>
                                                </span>

                                            <?php else : ?>

                                                <span class="badge bg-danger">
                                                    <?= $this->escape($item->status); ?>
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td>
                                            <?= (int) $item->entries_count; ?>
                                        </td>

                                        <td>
                                            <?= $this->escape($item->source_file); ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <?php echo $this->pagination->getListFooter(); ?>

                <input type="hidden" name="task" id="task" value="" />
                <input type="hidden" name="boxchecked" value="0" />

                <?php echo HTMLHelper::_('form.token'); ?>

            </form>
        </div>
    </div>
</div>
