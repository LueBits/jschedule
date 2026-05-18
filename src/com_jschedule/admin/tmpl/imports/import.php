<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

?>

<form
    action="<?= Route::_('index.php?option=com_jschedule&task=imports.upload') ?>"
    method="post"
    name="adminForm"
    id="adminForm"
    enctype="multipart/form-data">

    <div class="alert alert-info">

        <?= Text::_('COM_JSCHEDULE_IMPORT_INFO'); ?>

    </div>

    <div class="mb-3">

        <label class="form-label" for="zip_file">

            <?= Text::_('COM_JSCHEDULE_IMPORT_ZIP_FILE'); ?>

        </label>

        <input
            type="file"
            class="form-control"
            name="zip_file"
            accept=".zip"
            required>

    </div>

    <input type="hidden" name="task" value="" />

    <?= HTMLHelper::_('form.token'); ?>

</form>