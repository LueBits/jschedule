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

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\RecordStatus;
use LueBits\Component\JSchedule\Administrator\Domain\Import\MergeResult;

final class SupervisionMergeService
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function merge(string $importHash, \DateTimeImmutable $cutoffDate): MergeResult
    {
        $dateString = $cutoffDate->format($this->db->getDateFormat());

        $this->db->transactionStart();

        try {
            $this->deleteImportedSupervisions($dateString);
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

    private function deleteImportedSupervisions(string $cutoffDate): void
    {
        $query = $this->db->createQuery()
            ->delete($this->db->quoteName('#__jschedule_supervisions'))
            ->where($this->db->quoteName('record_status') . ' = ' . $this->db->quote(RecordStatus::IMPORTED->value))
            ->where($this->db->quoteName('date') . ' >= ' . $this->db->quote($cutoffDate));

        $this->db->setQuery($query)->execute();
    }

    private function insertSupervisionsFromStage(string $importHash): void
    {
        $user = Factory::getApplication()->getIdentity();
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
                updated_by,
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
                " . $this->db->quote((string) $user->username) . ",
                1
            FROM #__jschedule_stage_supervisions s
            LEFT JOIN #__jschedule_teachers t ON t.short_name = s.teacher_shortname
            LEFT JOIN #__jschedule_teachers st ON st.short_name = s.sub_teacher_shortname
            LEFT JOIN #__jschedule_corridors c ON c.short_name = s.corridor_shortname
            LEFT JOIN #__jschedule_supervisions sv
                ON sv.identity = s.identity
               AND sv.date = s.date
            WHERE s.import_hash = " . $this->db->quote($importHash) . "
              AND sv.id IS NULL";

        $this->db->setQuery($query)->execute();
    }
}
