<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

?>

<table class="table">
    <thead>
        <tr>
            <th style="width: 80px;">ID</th>
            <th style="width: 120px;">Short</th>
            <th style="width: auto;">Long Name</th>
            <th style="width: 120px;"></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($this->rooms as $room): ?>
            <tr>
                <td><?= (int) $room->id ?></td>
                <td><?= htmlspecialchars($room->short_name) ?></td>
                <td>
                    <input class="form-control"
                        type="text"
                        name="room[<?= (int)$room->id ?>][long_name]"
                        value="<?= htmlspecialchars($room->long_name ?? '') ?>"
                        size=80
                        maxlength=255 />
                </td>
                <td>
                    <button class="btn btn-primary btn-save" data-id="<?= (int)$room->id ?>">
                        Save
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>