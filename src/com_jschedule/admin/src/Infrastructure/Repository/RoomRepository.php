<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;

defined('_JEXEC') or die;

final class RoomRepository extends AbstractMasterDataRepository implements RoomRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_rooms';
    }

    protected function getUsageQuery(string $joinAlias): array
    {
        $db = $this->db;

        $subLessons = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->where($db->quoteName('l.room_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR')
            ->where($db->quoteName('l.sub_room_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        return [$subLessons];
    }
}
