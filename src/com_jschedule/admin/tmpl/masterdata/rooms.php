<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th class="w-1">ID</th>
                <th>Short</th>
                <th>Long Name</th>
                <th class="text-end">Aktionen</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($this->rooms as $room): ?>
                <tr>
                    <td class="w-1">
                        <?= (int) $room->id ?>
                    </td>
                    <td><?= htmlspecialchars($room->short_name) ?></td>
                    <td style="min-width:180px">
                        <input class="form-control"
                            type="text"
                            name="room[<?= (int)$room->id ?>][long_name]"
                            value="<?= htmlspecialchars($room->long_name ?? '') ?>"
                            size=80
                            maxlength=255 />
                    </td>
                    <td class="text-end">
                        <button class="btn btn-primary btn-save" data-id="<?= (int)$room->id ?>">
                            Save
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>