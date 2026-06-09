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
        <?php foreach ($this->subjects as $subject): ?>
            <tr>
                <td><?= (int) $subject->id ?></td>
                <td><?= htmlspecialchars($subject->short_name) ?></td>
                <td>
                    <input class="form-control"
                        type="text"
                        name="subject[<?= (int)$subject->id ?>][long_name]"
                        value="<?= htmlspecialchars($subject->long_name ?? '') ?>"
                        size=80
                        maxlength=255 />
                </td>
                <td>
                    <button class="btn btn-primary btn-save" data-id="<?= (int)$subject->id ?>">
                        Save
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>