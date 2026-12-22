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

use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;

defined('_JEXEC') or die;

final class SubjectRepository extends AbstractMasterDataRepository implements SubjectRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_subjects';
    }

    protected function getUsageQuery(string $joinAlias): array
    {
        $db = $this->db;

        $subLessons = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->where($db->quoteName('l.subject_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR')
            ->where($db->quoteName('l.sub_subject_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        return [$subLessons];
    }
}
