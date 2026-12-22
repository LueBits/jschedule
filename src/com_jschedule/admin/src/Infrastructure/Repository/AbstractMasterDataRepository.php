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

use Joomla\Database\DatabaseInterface;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\ArraySerializable;

abstract class AbstractMasterDataRepository
{
    public function __construct(
        protected readonly DatabaseInterface $db
    ) {}

    abstract protected function getTableName(): string;
    abstract protected function getUsageQuery(string $joinAlias): array;

    public function findAll(): array
    {
        return $this->loadData(false);
    }

    public function findAllWithUsage(): array
    {
        return $this->loadData(true);
    }

    private function loadData(bool $withUsage): array
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->createQuery();

        $query
            ->select([
                'src.id',
                'src.short_name',
                'src.long_name'
            ])
            ->from($db->quoteName($tableName, 'src'));

        if ($withUsage) {
            $subQueries = $this->getUsageQuery('src');

            $parts = array_map(fn($subQuery) => '(' . $subQuery . ')', $subQueries);

            $query->select(implode(' + ', $parts) . ' AS usage_count');
        }

        // Ordering
        $query->order($db->escape('src.short_name ASC'));
        return $db->setQuery($query)->loadObjectList(key: 'id');
    }

    /**
     * @param ArraySerializable[] $entries
     */
    public function upsert(array $entries): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        foreach ($entries as $entry) {
            $data = $entry->toArray();
            $columns = [];
            $values = [];
            $updates = [];

            // Spalten und Werte für INSERT vorbereiten
            foreach ($data as $column => $value) {
                if ($column === 'id') {
                    continue;
                }

                $columns[] = $db->quoteName($column);
                $values[] = $db->quote($value);

                // Für ON DUPLICATE KEY UPDATE: Alle Felder außer dem zusammengesetzten Schlüssel aktualisieren
                if ($column !== 'short_name') {
                    $updates[] = $db->quoteName($column) . ' = VALUES(' . $db->quoteName($column) . ')';
                }
            }

            $columnsStr = implode(', ', $columns);
            $valuesStr = implode(', ', $values);
            $updatesStr = implode(', ', $updates);

            $query = "
            INSERT INTO " . $db->quoteName($tableName) . " ($columnsStr)
            VALUES ($valuesStr)
            ON DUPLICATE KEY UPDATE $updatesStr
        ";

            $db->setQuery($query);
            $db->execute();
        }
    }

    public function updateLongName(int $id, ?string $longName): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->createQuery()
            ->update($db->quoteName($tableName))
            ->set('long_name = :long')
            ->where('id = :id');

        $query->bind(':long', $longName);
        $query->bind(':id', $id);

        $db->setQuery($query)->execute();
    }

    public function delete(int $id): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        $query = $db->createQuery()
            ->delete($db->quoteName($tableName))
            ->where('id = :id')
            ->bind(':id', $id);

        $db->setQuery($query)->execute();
    }
}
