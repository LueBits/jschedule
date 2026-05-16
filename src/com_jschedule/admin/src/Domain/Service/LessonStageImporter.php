<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Domain\Import\LessonSubstitution;
use Joomla\Database\DatabaseInterface;

final class LessonStageImporter
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    /**
     * @param LessonSubstitution[] $lessons
     */
    public function import(array $lessons, string $importHash, string $creator): void
    {
        $query = $this->db->getQuery(true)
            ->delete($this->db->quoteName('#__jschedule_stage_lessons'))
            ->where($this->db->quoteName('import_hash') . ' = ' . $this->db->quote($importHash));
        $this->db->setQuery($query)->execute();

        if ($lessons === []) {
            return;
        }

        $insertQuery = $this->db->getQuery(true)
            ->insert($this->db->quoteName('#__jschedule_stage_lessons'));

        foreach ($lessons as $lesson) {
            $row = array_merge(
                ['import_hash' => $importHash],
                $lesson->toArray(),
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
