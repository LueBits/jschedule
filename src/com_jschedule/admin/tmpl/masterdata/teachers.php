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
?>

<form action="index.php?option=com_jschedule&view=masterdata" method="post" name="adminForm" id="adminForm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th class="w-1">ID</th>
                    <th>Short</th>
                    <th>Fist Name</th>
                    <th>Last Name</th>
                    <th class="text-end">Aktionen</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($this->items as $item): ?>
                    <tr>
                        <td class="w-1">
                            <?= (int) $item->id ?>
                        </td>
                        <td><?= htmlspecialchars($item->short_name) ?></td>
                        <td style="min-width:180px">
                            <input class="form-control"
                                type="text"
                                name="item[<?= (int)$item->id ?>][first_name]"
                                value="<?= htmlspecialchars($item->first_name ?? '') ?>"
                                size=50
                                maxlength=255 />
                        </td>
                        <td style="min-width:180px">
                            <input class="form-control"
                                type="text"
                                name="item[<?= (int)$item->id ?>][last_name]"
                                value="<?= htmlspecialchars($item->last_name ?? '') ?>"
                                size=50
                                maxlength=255 />
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Speichern -->
                                <button
                                    type="submit"
                                    class="btn btn-outline-primary btn-sm"
                                    onclick="document.getElementById('task').value='masterdata.save'; document.getElementById('itemId').value='<?= (int)$item->id ?>';">
                                    <span class="fa-solid fa-save"></span>
                                </button>

                                <!-- Löschen -->
                                <button
                                    type="submit"
                                    class="btn btn-outline-danger btn-sm<?= $item->usage_count === 0 ? '' : ' disabled' ?>"
                                    onclick="document.getElementById('task').value='masterdata.delete'; document.getElementById('itemId').value='<?= (int)$item->id ?>';">
                                    <span class="fa-solid fa-trash"></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php
    //echo $this->pagination->getListFooter(); 
    ?>

    <input type="hidden" name="src" id="source" value="<?= $this->activeSource ?>">
    <input type="hidden" name="task" id="task" value="" />
    <input type="hidden" name="id" id="itemId" value="">

    <?php echo HTMLHelper::_('form.token'); ?>
</form>
