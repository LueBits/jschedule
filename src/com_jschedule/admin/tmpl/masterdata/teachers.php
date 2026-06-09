<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

?>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Short</th>
            <th>Fist Name</th>
            <th>Last Name</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($this->teachers as $teacher): ?>
            <tr>
                <td><?= (int) $teacher->id ?></td>
                <td><?= htmlspecialchars($teacher->short_name) ?></td>
                <td>
                    <input class="form-control"
                        type="text"
                        name="teacher[<?= (int)$teacher->id ?>][first_name]"
                        value="<?= htmlspecialchars($teacher->first_name ?? '') ?>"
                        size=50
                        maxlength=255 />
                </td>
                <td>
                    <input class="form-control"
                        type="text"
                        name="teacher[<?= (int)$teacher->id ?>][last_name]"
                        value="<?= htmlspecialchars($teacher->last_name ?? '') ?>"
                        size=50
                        maxlength=255 />
                </td>
                <td>
                    <button class="btn btn-primary btn-save" data-id="<?= (int)$teacher->id ?>">
                        Save
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>