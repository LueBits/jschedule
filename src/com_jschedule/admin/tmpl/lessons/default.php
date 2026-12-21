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

    <form action="<?= Route::_('index.php?option=com_jschedule&view=lessons'); ?>"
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
                        <th class="text-center">
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('COM_JSCHEDULE_IMPORTANT'),
                                'important',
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
                                Text::_('COM_JSCHEDULE_CLASS_SUBJECT'),
                                'class_name',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th>
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('COM_JSCHEDULE_ROOM'),
                                'room_name',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>

                        <th class="d-none d-md-table-cell"><?= Text::_('COM_JSCHEDULE_HINT'); ?></th>

                        <th class="d-none d-md-table-cell">
                            <?= Text::_('COM_JSCHEDULE_UPDATED'); ?>
                        </th>

                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($this->items as $i => $item) : ?>

                        <?php
                        $link = Route::_('index.php?option=com_jschedule&task=lesson.edit&id=' . (int) $item->id);
                        $isTeacherSub = !empty($item->sub_teacher_name) && $item->teacher_name !== $item->sub_teacher_name;
                        $isRoomSub    = !empty($item->sub_room_name) && $item->room_name !== $item->sub_room_name;
                        $isSubjectSub = !empty($item->sub_subject_name) && $item->subject_name != $item->sub_subject_name;

                        // effektive Werte (IST-Zustand)
                        $teacherShort = $isTeacherSub ? $item->sub_teacher_name : $item->teacher_name;
                        $teacherLong  = $isTeacherSub
                            ? trim($item->sub_teacher_firstname . ' ' . $item->sub_teacher_lastname)
                            : trim($item->teacher_firstname . ' ' . $item->teacher_lastname);

                        $teacherOriginal = trim($item->teacher_firstname . ' ' . $item->teacher_lastname);

                        $roomShort = $isRoomSub ? $item->sub_room_name : $item->room_name;
                        $roomLong  = $isRoomSub ? $item->sub_room_longname : $item->room_longname;

                        $roomOriginal = $item->room_name;

                        $classShort = $item->class_name;
                        $classLong  = $item->class_long;

                        $subjectShort = $isSubjectSub ? $item->sub_subject_name : $item->subject_name;
                        $subjectLong  = $isSubjectSub ? $item->sub_subject_longname : $item->subject_longname;
                        $subjectOriginal = $item->subject_name;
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
                                    'lessons.',
                                    true,
                                    'cb'
                                ); ?>
                            </td>

                            <!-- important -->
                            <td class="text-center">
                                <?php if ($item->important) : ?>
                                    <span class="text-danger" aria-hidden="true"><i class="fa-solid fa-circle-exclamation"></i></span>
                                <?php else : ?>
                                    <span class="text-muted" aria-hidden="true"><i class="fa-solid fa-exclamation"></i></span>
                                <?php endif; ?>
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

                            <!-- class -->
                            <td>
                                <div class="d-flex flex-column">

                                    <div class="fw-bold">
                                        <?= $this->escape($classShort); ?>
                                        · <?= $this->escape($subjectShort); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?= $this->escape($classLong); ?>
                                        · <?= $this->escape($subjectLong); ?>
                                    </div>

                                    <?php if ($isSubjectSub): ?>
                                        <div class="small mt-1">
                                            <span class="badge bg-info">Änderung</span>
                                            <span class="text-muted">
                                                statt <?= $this->escape($subjectOriginal); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </td>

                            <!-- room -->
                            <td>
                                <div class="d-flex flex-column">

                                    <div class="fw-bold">
                                        <?= $this->escape($roomShort); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?= $this->escape($roomLong); ?>
                                    </div>

                                    <?php if ($isRoomSub): ?>
                                        <div class="small mt-1">
                                            <span class="badge bg-info">
                                                Raumwechsel
                                            </span>
                                            <span class="text-muted">
                                                statt <?= $this->escape($roomOriginal); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </td>

                            <!-- hint -->
                            <td class="d-none d-md-table-cell text-muted small">
                                <?= $this->escape($item->hint); ?>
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