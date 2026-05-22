<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\RecordStatus;
use Lenne\Component\JSchedule\Administrator\Domain\Import\MergeResult;

final class SupervisionMergeService
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function merge(string $importHash): MergeResult
    {
        $this->db->transactionStart();

        try {
            $this->deleteImportedSupervisions();
            $inserted = $this->db->getAffectedRows();

            $this->insertSupervisionsFromStage($importHash);
            $updated = $this->db->getAffectedRows();

            $this->db->transactionCommit();

            return new MergeResult($inserted, $updated);
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }

    private function deleteImportedSupervisions(): void
    {
        $query = $this->db->getQuery(true)
            ->delete($this->db->quoteName('#__jschedule_supervisions'));

        $this->db->setQuery($query)->execute();
    }

    private function insertSupervisionsFromStage(string $importHash): void
    {
        $query = "
            INSERT INTO #__jschedule_supervisions (
                import_hash,
                identity,
                date,
                period,
                teacher_id,
                sub_teacher_id,
                corridor_id,
                record_status,
                published
            )
            SELECT
                s.import_hash,
                s.identity,
                s.date,
                s.period,
                t.id,
                st.id,
                c.id,
                " . $this->db->quote(RecordStatus::IMPORTED->value) . ",
                1
            FROM #__jschedule_stage_supervisions s
            LEFT JOIN #__jschedule_teachers t ON t.short_name = s.teacher_shortname
            LEFT JOIN #__jschedule_teachers st ON st.short_name = s.sub_teacher_shortname
            LEFT JOIN #__jschedule_corridors c ON c.short_name = s.corridor_shortname
            WHERE s.import_hash = " . $this->db->quote($importHash);

        $this->db->setQuery($query)->execute();
    }
}
