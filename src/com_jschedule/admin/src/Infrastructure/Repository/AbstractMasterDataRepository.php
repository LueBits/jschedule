<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Joomla\Database\DatabaseInterface;
use DateTimeImmutable;

defined('_JEXEC') or die;

abstract class AbstractMasterDataRepository
{
    public function __construct(
        protected readonly DatabaseInterface $db
    ) {}

    abstract protected function getTableName(): string;

    public function upsert(array $entries): void
    {
        $db = $this->db;
        $tableName = $this->getTableName();

        foreach ($entries as $entry) {
            $columns = [];
            $values = [];
            $updates = [];

            // Spalten und Werte für INSERT vorbereiten
            foreach (get_object_vars($entry) as $column => $value) {
                $columns[] = $db->quoteName($column);
                $values[] = $db->quote($value);

                // Für ON DUPLICATE KEY UPDATE: Alle Felder außer dem zusammengesetzten Schlüssel aktualisieren
                if ($column !== 'shortName') {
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
}
