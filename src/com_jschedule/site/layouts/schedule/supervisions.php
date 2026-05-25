<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;

/**
 * @var array $displayData
 */

$supervisions = $displayData['supervisions'] ?? [];

if ($supervisions === []) {
    return;
}
?>

<section class="com-jschedule__supervisions">

    <h2>
        <?= Text::_('COM_JSCHEDULE_SUPERVISIONS'); ?>
    </h2>

    <table class="table">

        <thead>
            <tr>
                <th>Stunde</th>
                <th>Lehrer</th>
                <th>Bereich</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($supervisions as $supervision): ?>

                <tr>

                    <td>
                        <?= $this->escape($supervision->periodLabel); ?>
                    </td>

                    <td>
                        <?= $this->escape((string) $supervision->subTeacher ?: (string) $supervision->teacher); ?>
                    </td>

                    <td>
                        <?= $this->escape((string) $supervision->corridor); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</section>