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

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class TeacherRepository extends AbstractMasterDataRepository implements TeacherRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_teachers';
    }

    protected function getUsageQuery(string $joinAlias): array
    {
        $db = $this->db;

        $subLessons = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_lessons', 'l'))
            ->where($db->quoteName('l.teacher_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR')
            ->where($db->quoteName('l.sub_teacher_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        $subSupervisions = $db->createQuery()
            ->select('COUNT(*)')
            ->from($db->quoteName('#__jschedule_supervisions', 's'))
            ->where($db->quoteName('s.teacher_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR')
            ->where($db->quoteName('s.sub_teacher_id') . ' = ' . $db->quoteName($joinAlias . '.id'), 'OR');

        return [$subLessons, $subSupervisions];
    }

    public function findAll(): array
    {
        return $this->loadTeachers(false);
    }

    public function findAllWithUsage(): array
    {
        return $this->loadTeachers(true);
    }

    private function loadTeachers(bool $withUsage): array
    {
        $db = $this->db;

        $query = $db->createQuery()
            ->select([
                't.id',
                't.short_name',
                't.first_name',
                't.last_name',
            ])
            ->from($db->quoteName($this->getTableName(), 't'));

        if ($withUsage) {
            $subQueries = $this->getUsageQuery('t');

            $parts = array_map(fn($subQuery) => '(' . $subQuery . ')', $subQueries);

            $query->select(implode(' + ', $parts) . ' AS usage_count');
        }

        // Ordering
        $query->order($db->escape('t.short_name ASC'));

        return $db->setQuery($query)->loadObjectList('id');
    }

    public function updateNames(int $id, ?string $firstName, ?string $lastName): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->createQuery()
            ->update($db->quoteName($tableName))
            ->set($db->quoteName('first_name') . ' = :first')
            ->set($db->quoteName('last_name') . ' = :last')
            ->where($db->quoteName('id') . ' = :id');

        $query->bind(':first', $firstName);
        $query->bind(':last', $lastName);
        $query->bind(':id', $id);

        $db->setQuery($query)->execute();
    }
}
