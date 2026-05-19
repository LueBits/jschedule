<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Joomla\Database\DatabaseInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;
use DateTimeImmutable;

defined('_JEXEC') or die;

final class ScheduleRepository implements ScheduleRepositoryInterface
{
    private const TABLE_NAME = '#__jschedule_lessons';

    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function findAll(array $filters = []): array
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName(self::TABLE_NAME));

        $conditions = [];

        foreach ($filters as $column => $value) {
            $conditions[] = $this->buildCondition($column, $value);
        }

        if (!empty($conditions)) {
            $query->where($conditions);
        }

        $this->db->setQuery($query);

        return $this->db->loadObjectList() ?? [];
    }

    public function findById(int $id): ?object
    {
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from($this->db->quoteName(self::TABLE_NAME))
            ->where($this->db->quoteName('id') . ' = ' . (int) $id);

        $this->db->setQuery($query);

        return $this->db->loadObject();
    }

    public function save(array $data): bool
    {
        if (isset($data['id']) && $data['id'] > 0) {
            return $this->update((int) $data['id'], $data);
        }

        return $this->insert($data);
    }

    public function delete(int $id): bool
    {
        $query = $this->db->getQuery(true)
            ->delete($this->db->quoteName(self::TABLE_NAME))
            ->where($this->db->quoteName('id') . ' = ' . (int) $id);

        $this->db->setQuery($query);

        return (bool) $this->db->execute();
    }

    private function insert(array $data): bool
    {
        $columns = [];
        $values = [];

        foreach ($data as $column => $value) {
            if ($column === 'id') {
                continue;
            }

            $columns[] = $this->db->quoteName($column);
            $values[] = $this->prepareValue($value);
        }

        if (empty($columns)) {
            return false;
        }

        $query = $this->db->getQuery(true)
            ->insert($this->db->quoteName(self::TABLE_NAME))
            ->columns($columns)
            ->values(implode(', ', $values));

        $this->db->setQuery($query);

        return (bool) $this->db->execute();
    }

    private function update(int $id, array $data): bool
    {
        $sets = [];

        foreach ($data as $column => $value) {
            if ($column === 'id') {
                continue;
            }

            $sets[] = $this->db->quoteName($column) . ' = ' . $this->prepareValue($value);
        }

        if (empty($sets)) {
            return false;
        }

        $query = $this->db->getQuery(true)
            ->update($this->db->quoteName(self::TABLE_NAME))
            ->set($sets)
            ->where($this->db->quoteName('id') . ' = ' . $id);

        $this->db->setQuery($query);

        return (bool) $this->db->execute();
    }

    private function buildCondition(string $column, mixed $value): string
    {
        $quotedName = $this->db->quoteName($column);

        if ($value instanceof DateTimeImmutable) {
            $value = $value->format('Y-m-d H:i:s');
        }

        if (is_array($value)) {
            $quotedValues = array_map(fn ($item) => $item === null ? 'NULL' : $this->db->quote($item), $value);

            return $quotedName . ' IN (' . implode(', ', $quotedValues) . ')';
        }

        if ($value === null) {
            return $quotedName . ' IS NULL';
        }

        return $quotedName . ' = ' . $this->db->quote($value);
    }

    private function prepareValue(mixed $value): string
    {
        if ($value instanceof DateTimeImmutable) {
            return $this->db->quote($value->format('Y-m-d H:i:s'));
        }

        return $value === null ? 'NULL' : $this->db->quote($value);
    }
}
