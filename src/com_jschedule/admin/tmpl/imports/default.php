<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var array $items */

?>

<div class="container-fluid">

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

        <?php if (empty($items)) : ?>

            <tr>
                <td colspan="6">
                    <?= Text::_('COM_JSCHEDULE_NO_IMPORTS'); ?>
                </td>
            </tr>

        <?php else : ?>

            <?php foreach ($items as $item) : ?>

                <tr>

                    <td>
                        <?= $this->escape($item->started_at); ?>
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