<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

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
                <?php foreach ($this->teachers as $teacher): ?>
                    <tr>
                        <td class="w-1">
                            <?= (int) $teacher->id ?>
                        </td>
                        <td><?= htmlspecialchars($teacher->short_name) ?></td>
                        <td style="min-width:180px">
                            <input class="form-control"
                                type="text"
                                name="teacher[<?= (int)$teacher->id ?>][first_name]"
                                value="<?= htmlspecialchars($teacher->first_name ?? '') ?>"
                                size=50
                                maxlength=255 />
                        </td>
                        <td style="min-width:180px">
                            <input class="form-control"
                                type="text"
                                name="teacher[<?= (int)$teacher->id ?>][last_name]"
                                value="<?= htmlspecialchars($teacher->last_name ?? '') ?>"
                                size=50
                                maxlength=255 />
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Speichern -->
                                <button
                                    type="submit"
                                    class="btn btn-outline-primary btn-sm"
                                    onclick="document.getElementById('task').value='masterdata.save'; document.getElementById('teacherId').value='<?= (int)$teacher->id ?>';">
                                    <span class="fa-solid fa-save"></span>
                                </button>

                                <!-- Löschen -->
                                <button
                                    type="submit"
                                    class="btn btn-outline-danger btn-sm<?= $teacher->usage_count === 0 ? '' : ' disabled' ?>"
                                    onclick="document.getElementById('task').value='masterdata.delete'; document.getElementById('teacherId').value='<?= (int)$teacher->id ?>';">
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

    <input type="hidden" name="layout" id="layout" value="teachers">
    <input type="hidden" name="task" id="task" value="" />
    <input type="hidden" name="id" id="teacherId" value="">
    <input type="hidden" name="first" id="firstName" value="">
    <input type="hidden" name="last" id="lastName" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>