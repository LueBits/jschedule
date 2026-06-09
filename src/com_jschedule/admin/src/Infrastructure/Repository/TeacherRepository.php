<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class TeacherRepository extends AbstractMasterDataRepository implements TeacherRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_teachers';
    }

        public function findAll(): array
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->getQuery(true);

        $query
            ->select([
                'id',
                'short_name',
                'first_name',
                'last_name'
            ])
            ->from($db->quoteName($tableName));

        // Ordering
        $query->order($db->escape('short_name ASC'));
        return $db->setQuery($query)->loadObjectList(key: 'id');
    }

    public function updateNames(int $id, ?string $fistName, ?string $lastName): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->getQuery(true)
            ->update($db->quoteName($tableName))
            ->set('first_name = :first')
            ->set('last_name = :last')
            ->where('id = :id');

        $query->bind(':fist', $firstName);
        $query->bind(':last', $lastName);
        $query->bind(':id', $id);

        $db->setQuery($query)->execute();
    }
}
