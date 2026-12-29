<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Repository;

use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;

defined('_JEXEC') or die;

final class CorridorRepository extends AbstractMasterDataRepository implements CorridorRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_corridors';
    }

    protected function getUsageQuery(string $joinAlias): array
    {
        $db = $this->db;

        $subSupervisions = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_supervisions', 's'))
            ->where($db->quoteName('s.corridor_id') . ' = ' . $db->quoteName($joinAlias . '.id'));

        return [$subSupervisions];
    }
}
