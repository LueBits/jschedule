<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

/**
 * @var \LueBits\Component\JSchedule\Site\View\Auth\HtmlView $this
 */
?>

<div class="com-jschedule-login container">

    <div class="card shadow-sm">

        <div class="card-body">

            <h1 class="mb-4">
                <?= Text::_('COM_JSCHEDULE_LOGIN_TITLE'); ?>
            </h1>

            <?php if ($this->hasError) : ?>
                <div class="alert alert-danger">
                    <?= Text::_('COM_JSCHEDULE_LOGIN_FAILED'); ?>
                </div>
            <?php endif; ?>

            <form
                action="<?= Route::_('index.php?option=com_jschedule&task=auth.login'); ?>"
                method="post">

                <div class="mb-3">

                    <label class="form-label" for="jschedule-password">
                        <?= Text::_('COM_JSCHEDULE_LOGIN_PASSWORD'); ?>
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="jschedule-password"
                        class="form-control"
                        required
                        autocomplete="current-password">

                </div>

                <button
                    type="submit"
                    class="btn btn-primary">
                    <?= Text::_('COM_JSCHEDULE_LOGIN_SUBMIT'); ?>
                </button>

                <input
                    type="hidden"
                    name="Itemid"
                    value="<?= $this->itemid; ?>">

                <input
                    type="hidden"
                    name="<?= Session::getFormToken(); ?>"
                    value="1">

            </form>

        </div>

    </div>

</div>