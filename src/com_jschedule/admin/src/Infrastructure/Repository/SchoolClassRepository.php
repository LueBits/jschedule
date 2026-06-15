<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;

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

        $subLessons = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->where($db->quoteName('l.class_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        return [$subLessons];
    }
}
