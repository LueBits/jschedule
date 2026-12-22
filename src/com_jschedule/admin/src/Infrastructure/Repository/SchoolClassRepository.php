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

use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;

defined('_JEXEC') or die;

final class SchoolClassRepository extends AbstractMasterDataRepository implements SchoolClassRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_classes';
    }

    protected function getUsageQuery(string $joinAlias): array
    {
        $db = $this->db;

        $subLessons = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->where($db->quoteName('l.class_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        return [$subLessons];
    }
}
