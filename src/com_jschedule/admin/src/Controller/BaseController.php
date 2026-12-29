<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\DI\ContainerAwareTrait;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\AclService;

abstract class BaseController extends AdminController
{
    use ContainerAwareTrait;

    private ?AclService $acl = null;

    protected function getAcl(): AclService
    {
        if ($this->acl === null) {
            $this->acl = $this->getContainer()->get(AclService::class);
        }

        return $this->acl;
    }

    protected function checkAccess(): void
    {
        if (!$this->getAcl()->canManage()) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
    }

    protected function checkAdminAccess(): void
    {
        if (!$this->getAcl()->isAdmin()) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }
    }
}
