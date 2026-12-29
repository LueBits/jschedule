<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

final class DailyhintTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__jschedule_daily_hints', 'id', $db);
    }

    /**
     * Validation before storing
     */
    public function check(): bool
    {
        // published normalisieren
        $this->published = (int) $this->published === 1 ? 1 : 0;

        return true;
    }

    /**
     * Override store to ensure timestamps / consistency
     */
    public function store($updateNulls = false): bool
    {
        $user = Factory::getApplication()->getIdentity();
        $this->updated_by = (string) $user->username;
        $this->updated_at = Factory::getDate()->toSql();
        return parent::store($updateNulls);
    }
}
