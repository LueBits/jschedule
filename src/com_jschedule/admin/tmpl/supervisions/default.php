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
use Joomla\CMS\Router\Route;

$wa = $this->getDocument()->getWebAssetManager();

$wa->useScript('keepalive')
    ->useScript('table.columns')
    ->useScript('multiselect')
    ->useScript('core')
    ->useScript('searchtools');
?>

<div class="container-fluid jschedule-lessons">

    <form action="<?= Route::_('index.php?option=com_jschedule&view=supervisions'); ?>"
        method="post"
        name="adminForm"
        id="adminForm"
        class="js-stools-form">

        <!-- 🔍 Search Tools -->
        <div class="mb-3">
            <?= LayoutHelper::render('joomla.searchtools.default', [
                'view' => $this,
                'options' => [
                    'activeOrder' => $this->listOrder,
                    'activeDirection' => $this->listDirn,
                ],
            ]); ?>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">

                <thead>
                    <tr>
                        <th class="w-1 text-center d-none d-md-table-cell">#</th>
                        <th class="w-1 text-center"><?= HTMLHelper::_('grid.checkall'); ?></th>
                        <!-- Status -->
                        <th class="text-center">
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('JSTATUS'),
                                'published',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th>
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('COM_JSCHEDULE_DATE_PERIOD'),
                                'date_period',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th>
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('COM_JSCHEDULE_TEACHER'),
                                'teacher_name',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th>
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('COM_JSCHEDULE_CORRIDOR'),
                                'corridor_name',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th class="d-none d-md-table-cell">
                            <?= Text::_('COM_JSCHEDULE_UPDATED'); ?>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($this->items as $i => $item) : ?>

                        <?php
                        $link = Route::_('index.php?option=com_jschedule&task=supervision.edit&id=' . (int) $item->id);
                        $isTeacherSub = !empty($item->sub_teacher_name) && $item->teacher_name !== $item->sub_teacher_name;

                        // effektive Werte (IST-Zustand)
                        $teacherShort = $isTeacherSub ? $item->sub_teacher_name : $item->teacher_name;
                        $teacherLong  = $isTeacherSub
                            ? trim($item->sub_teacher_firstname . ' ' . $item->sub_teacher_lastname)
                            : trim($item->teacher_firstname . ' ' . $item->teacher_lastname);

                        $teacherOriginal = trim($item->teacher_firstname . ' ' . $item->teacher_lastname);

                        $corridorShort = $item->corridor_name;
                        $corridorLong  = $item->corridor_longname;
                        ?>

                        <tr>
                            <!-- # -->
                            <td class="text-center d-none d-md-table-cell">
                                <?= $this->pagination->getRowOffset($i); ?>
                            </td>
                            <!-- checkbox -->
                            <td class="text-center">
                                <?= HTMLHelper::_('grid.id', $i, $item->id); ?>
                            </td>

                            <!-- Status -->
                            <td class="text-center">
                                <?= HTMLHelper::_(
                                    'jgrid.published',
                                    $item->published,
                                    $i,
                                    'supervisions.',
                                    true,
                                    'cb'
                                ); ?>
                            </td>

                            <!-- date / period -->
                            <td>
                                <a href="<?= $link; ?>" class="fw-bold">
                                    <?= $this->escape($item->date); ?>
                                </a>
                                <div class="small text-muted">
                                    <?= $this->escape($item->period); ?>
                                </div>
                            </td>

                            <!-- teacher -->
                            <td>
                                <div class="d-flex flex-column">

                                    <!-- IST -->
                                    <div class="fw-bold">
                                        <?= $this->escape($teacherShort); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?= $this->escape($teacherLong); ?>
                                    </div>

                                    <!-- Abweichung -->
                                    <?php if ($isTeacherSub): ?>
                                        <div class="small mt-1">
                                            <span class="badge bg-info">
                                                Vertretung
                                            </span>
                                            <span class="text-muted">
                                                statt <?= $this->escape($teacherOriginal); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </td>

                            <!-- corridor -->
                            <td>
                                <div class="d-flex flex-column">

                                    <div class="fw-bold">
                                        <?= $this->escape($corridorShort); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?= $this->escape($corridorLong); ?>
                                    </div>

                                </div>
                            </td>

                            <!-- updated -->
                            <td>
                                <div class="d-flex flex-column">

                                    <div class="fw-bold">
                                        <?= $this->escape($item->updated_by); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?= HTMLHelper::_('date', $item->updated_at, Text::_('DATE_FORMAT_LC6')) ?>
                                    </div>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>

        <!-- pagination -->
        <div class="mt-3">
            <?= $this->pagination->getListFooter(); ?>
        </div>

        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">

        <?= HTMLHelper::_('form.token'); ?>

    </form>

</div>
