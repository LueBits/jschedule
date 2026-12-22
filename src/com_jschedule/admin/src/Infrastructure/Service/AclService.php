<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\User\User;

final class AclService
{
    private User $user;

    public function __construct(
        private readonly CMSApplicationInterface $app
    ) {
        $this->user = $app->getIdentity();
    }

    public function canManage(): bool
    {
        return $this->user->authorise('core.manage', 'com_jschedule');
    }

    public function isAdmin(): bool
    {
        return $this->user->authorise('core.admin', 'com_jschedule');
    }
}
