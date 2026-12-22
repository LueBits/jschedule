<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Joomla\Database\QueryInterface;

abstract class AbstractStageImporter
{
    private const CHUNK_SIZE = 500;

    public function __construct(
        protected DatabaseInterface $db,
    ) {}

    abstract protected function getTableName(): string;

    /**
     * Maps raw input DTOs to domain entities with a toArray() method.
     */
    abstract protected function mapEntities(array $inputs): array;

    public function import(array $inputs, string $importHash, string $creator, \DateTimeImmutable $lowerBound): void
    {
        // map entities
        $entities = $this->mapEntities($inputs);

        // clear stage
        $this->clearStage($importHash);

        // filter out entities older than lowerBound
        $entities = array_filter(
            $entities,
            static fn($entity) => $entity->date >= $lowerBound
        );
        
        if ($entities === []) {
            return;
        }

        // insert entities in chunks to avoid max_allowed_packet limits
        foreach (array_chunk($entities, self::CHUNK_SIZE) as $chunk) {
            $this->insertChunk($chunk, $importHash, $creator);
        }
    }

    public function clearStage(string $importHash): void
    {
        $query = $this->db->createQuery()
            ->delete($this->db->quoteName($this->getTableName()))
            ->where($this->db->quoteName('import_hash') . ' = ' . $this->db->quote($importHash));
        $this->db->setQuery($query)->execute();
    }

    private function insertChunk(array $chunk, string $importHash, string $creator): void
    {
        $insertQuery = $this->db->createQuery()
            ->insert($this->db->quoteName($this->getTableName()));
        $columnsSet  = false;

        foreach ($chunk as $entity) {
            $row = array_merge(
                ['import_hash' => $importHash],
                $entity->toArray(),
                ['created_by' => $creator !== '' ? $creator : null],
            );

            if (!$columnsSet) {
                $insertQuery->columns(
                    array_map([$this->db, 'quoteName'], array_keys($row))
                );
                $columnsSet = true;
            }

            $insertQuery->values(implode(', ', $this->quoteRow($row)));
        }

        $this->db->setQuery($insertQuery)->execute();
    }

    private function quoteRow(array $row): array
    {
        return array_map(function (mixed $value): string {
            return match (true) {
                is_null($value) => 'NULL',
                is_int($value)  => (string) $value,
                default         => $this->db->quote($value),
            };
        }, $row);
    }
}
