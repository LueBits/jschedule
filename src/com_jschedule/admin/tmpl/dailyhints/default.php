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
    ->useScript('core')
    ->useScript('searchtools');
?>

<div class="container-fluid jschedule-lessons">

    <form action="<?= Route::_('index.php?option=com_jschedule&view=dailyhints'); ?>"
        method="post"
        name="adminForm"
        id="adminForm"
        class="js-stools-form">

        <?php if (!empty($this->filterForm)) : ?>
            <div class="mb-3">
                <?= LayoutHelper::render('joomla.searchtools.default', [
                    'view' => $this,
                    'options' => [
                        'activeOrder' => $this->listOrder,
                        'activeDirection' => $this->listDirn,
                    ],
                ]); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th class="w-1 text-center d-none d-md-table-cell">#</th>
                        <th class="w-1 text-center"><?= HTMLHelper::_('grid.checkall'); ?></th>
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
                                Text::_('COM_JSCHEDULE_DATE'),
                                'date',
                                $this->listDirn,
                                $this->listOrder
                            ); ?>
                        </th>
                        <th>
                            <?= HTMLHelper::_(
                                'searchtools.sort',
                                Text::_('JGLOBAL_TITLE'),
                                'title',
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
                        <?php $link = Route::_('index.php?option=com_jschedule&task=dailyhint.edit&id=' . (int) $item->id); ?>
                        <tr>
                            <td class="text-center d-none d-md-table-cell">
                                <?= $this->pagination->getRowOffset($i); ?>
                            </td>
                            <td class="text-center">
                                <?= HTMLHelper::_('grid.id', $i, $item->id); ?>
                            </td>
                            <td class="text-center">
                                <?= HTMLHelper::_(
                                    'jgrid.published',
                                    $item->published,
                                    $i,
                                    'dailyhints.',
                                    true,
                                    'cb'
                                ); ?>
                            </td>
                            <td>
                                <a href="<?= $link; ?>" class="fw-bold">
                                    <?= $this->escape($item->date); ?>
                                </a>
                            </td>
                            <td>
                                <div class="fw-bold">
                                    <?= $this->escape($item->title); ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <div class="fw-bold">
                                        <?= $this->escape($item->updated_by); ?>
                                    </div>
                                    <div class="small text-muted">
                                        <?= $this->escape($item->updated_at); ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?= $this->pagination->getListFooter(); ?>
        </div>

        <input type="hidden" name="task" value="">
        <input type="hidden" name="boxchecked" value="0">
        <?= HTMLHelper::_('form.token'); ?>
    </form>

</div>
