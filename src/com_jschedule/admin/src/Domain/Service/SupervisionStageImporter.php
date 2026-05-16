<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Domain\Import\Supervision;
use Joomla\Database\DatabaseInterface;

final class SupervisionStageImporter
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    /**
     * @param Supervision[] $supervisions
     */
    public function import(array $supervisions, string $importHash, string $creator): void
    {
        $query = $this->db->getQuery(true)
            ->delete($this->db->quoteName('#__jschedule_stage_supervisions'))
            ->where($this->db->quoteName('import_hash') . ' = ' . $this->db->quote($importHash));
        $this->db->setQuery($query)->execute();

        if ($supervisions === []) {
            return;
        }

        $insertQuery = $this->db->getQuery(true)
            ->insert($this->db->quoteName('#__jschedule_stage_supervisions'));

        foreach ($supervisions as $supervision) {
            $row = array_merge(
                ['import_hash' => $importHash],
                $supervision->toArray(),
                ['created_by' => $creator !== '' ? $creator : null],
            );

            if (!isset($columnsSet)) {
                $insertQuery->columns(array_map([$this->db, 'quoteName'], array_keys($row)));
                $columnsSet = true;
            }

            $values = array_map(function (mixed $value): string {
                return match (true) {
                    is_null($value)  => 'NULL',
                    is_int($value)   => (string) $value,
                    default          => $this->db->quote($value),
                };
            }, $row);

            $insertQuery->values(implode(', ', $values));
        }

        $this->db->setQuery($insertQuery)->execute();
    }
}
