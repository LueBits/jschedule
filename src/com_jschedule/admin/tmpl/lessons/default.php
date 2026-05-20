<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

$wa = $this->getDocument()->getWebAssetManager();

$wa->useScript('keepalive')
    ->useScript('table.columns')
    ->useScript('multiselect')
    ->useScript('searchtools');
?>

<div class="container-fluid jschedule-lessons">

    <form action="<?= Route::_('index.php?option=com_jschedule&view=lessons'); ?>"
        method="post"
        name="adminForm"
        id="adminForm">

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
                        <th class="w-1 text-center"><?= HTMLHelper::_('grid.checkall'); ?></th>
                        <th class="text-center"><?= Text::_('JSTATUS'); ?></th>
                        <th><?= Text::_('COM_JSCHEDULE_DATE'); ?></th>
                        <th><?= Text::_('COM_JSCHEDULE_PERIOD'); ?></th>
                        <th><?= Text::_('COM_JSCHEDULE_CLASS'); ?></th>
                        <th class="d-none d-lg-table-cell"><?= Text::_('COM_JSCHEDULE_TEACHER'); ?></th>
                        <th class="d-none d-lg-table-cell"><?= Text::_('COM_JSCHEDULE_ROOM'); ?></th>
                        <th class="d-none d-lg-table-cell"><?= Text::_('COM_JSCHEDULE_SUBJECT'); ?></th>
                        <th class="d-none d-md-table-cell"><?= Text::_('COM_JSCHEDULE_HINT'); ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($this->items as $i => $item) : ?>

                        <?php
                        $link = Route::_('index.php?option=com_jschedule&task=lesson.edit&id=' . (int) $item->id);
                        ?>

                        <tr>

                            <!-- checkbox -->
                            <td class="text-center">
                                <?= HTMLHelper::_('grid.id', $i, $item->id); ?>
                            </td>
                            
                            <!-- status -->
                            <td class="text-center">
                                <?= HTMLHelper::_('jgrid.published', $item->published, $i, 'lessons.', true, 'cb'); ?>
                            </td>

                            <!-- date -->
                            <td>
                                <a href="<?= $link; ?>" class="fw-bold">
                                    <?= $this->escape($item->date); ?>
                                </a>
                            </td>

                            <!-- period -->
                            <td>
                                <?= $this->escape($item->period); ?>
                            </td>

                            <!-- class -->
                            <td>
                                <?= $this->escape($item->class_name ?? $item->class_id); ?>
                            </td>

                            <!-- teacher -->
                            <td class="d-none d-lg-table-cell">
                                <?= $this->escape($item->teacher_name ?? $item->teacher_id); ?>
                            </td>

                            <!-- room -->
                            <td class="d-none d-lg-table-cell">
                                <?= $this->escape($item->room_name ?? $item->room_id); ?>
                            </td>

                            <!-- subject -->
                            <td class="d-none d-lg-table-cell">
                                <?= $this->escape($item->subject_name ?? $item->subject_id); ?>
                            </td>

                            <!-- hint -->
                            <td class="d-none d-md-table-cell text-muted small">
                                <?= $this->escape($item->hint); ?>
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