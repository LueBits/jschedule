<?php

declare(strict_types=1);

use Joomla\CMS\Language\Text;

defined('_JEXEC') or die;

/**
 * @var array $displayData
 */

$dailyHints = $displayData['dailyHints'];

if ($dailyHints === []) {
    return;
}

?>

<section class="com-jschedule__daily-hints">

    <h2>
        <?= Text::_('COM_JSCHEDULE_DAILY_HINTS'); ?>
    </h2>

    <?php foreach ($dailyHints as $hint): ?>

        <article class="com-jschedule__daily-hint">

            <?= $hint->content; ?>

        </article>

    <?php endforeach; ?>

</section>