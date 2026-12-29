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

final class LessonMergeService
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function merge(string $importHash, \DateTimeImmutable $cutoffDate): MergeResult
    {
        $dateString = $cutoffDate->format($this->db->getDateFormat());
        $this->db->transactionStart();

        try {
            $this->deleteImportedLessons($dateString);

            $this->insertImportedFromStage($importHash);
            $inserted = $this->db->getAffectedRows();

            $this->updateManualLessonsFromStage($importHash);
            $updated = $this->db->getAffectedRows();

            $this->db->transactionCommit();

            return new MergeResult($inserted, $updated);
        } catch (\Throwable $e) {
            $this->db->transactionRollback();
            throw $e;
        }
    }

    /**
     * Löscht alle automatisch importierten Einträge.
     * Wichtig: Manual bleibt unangetastet.
     */
    private function deleteImportedLessons(string $cutoffDate): void
    {
        $query = $this->db->createQuery()
            ->delete($this->db->quoteName('#__jschedule_lessons'))
            ->where($this->db->quoteName('record_status') . ' = ' . $this->db->quote(RecordStatus::IMPORTED->value))
            ->where($this->db->quoteName('date') . ' >= ' . $this->db->quote($cutoffDate));

        $this->db->setQuery($query)->execute();
    }

    /**
     * Baut imported Zustand komplett neu aus Stage auf
     */
    private function insertImportedFromStage(string $importHash): void
    {
        $user = Factory::getApplication()->getIdentity();
        $query = "
            INSERT INTO #__jschedule_lessons (
                import_hash,
                identity,
                date,
                period,
                lesson_number,
                coupling,
                class_id,
                teacher_id,
                sub_teacher_id,
                room_id,
                sub_room_id,
                subject_id,
                sub_subject_id,
                record_status,
                updated_by,
                published
            )
            SELECT
                s.import_hash,
                s.identity,
                s.date,
                s.period,
                s.lesson_number,
                s.coupling,
                c.id,
                t.id,
                st.id,
                r.id,
                sr.id,
                sub.id,
                ssub.id,
                " . $this->db->quote(RecordStatus::IMPORTED->value) . ",
                " . $this->db->quote((string) $user->username) . ",
                1
            FROM #__jschedule_stage_lessons s
            LEFT JOIN #__jschedule_classes c ON c.short_name = s.class_shortname
            LEFT JOIN #__jschedule_teachers t ON t.short_name = s.teacher_shortname
            LEFT JOIN #__jschedule_teachers st ON st.short_name = s.sub_teacher_shortname
            LEFT JOIN #__jschedule_rooms r ON r.short_name = s.room_shortname
            LEFT JOIN #__jschedule_rooms sr ON sr.short_name = s.sub_room_shortname
            LEFT JOIN #__jschedule_subjects sub ON sub.short_name = s.subject_shortname
            LEFT JOIN #__jschedule_subjects ssub ON ssub.short_name = s.sub_subject_shortname
            LEFT JOIN #__jschedule_lessons l
                ON l.identity = s.identity
               AND l.date = s.date
            WHERE s.import_hash = " . $this->db->quote($importHash) . "
              AND l.id IS NULL";

        $this->db->setQuery($query)->execute();
    }

    /**
     * Manual Records werden aktualisiert,
     * aber hint darf NIEMALS überschrieben werden.
     */
    private function updateManualLessonsFromStage(string $importHash): void
    {
        $user = Factory::getApplication()->getIdentity();
        $query = "
            UPDATE #__jschedule_lessons l
            JOIN #__jschedule_stage_lessons s
                ON l.identity = s.identity
               AND l.date = s.date
            LEFT JOIN #__jschedule_classes c ON c.short_name = s.class_shortname
            LEFT JOIN #__jschedule_teachers t ON t.short_name = s.teacher_shortname
            LEFT JOIN #__jschedule_teachers st ON st.short_name = s.sub_teacher_shortname
            LEFT JOIN #__jschedule_rooms r ON r.short_name = s.room_shortname
            LEFT JOIN #__jschedule_rooms sr ON sr.short_name = s.sub_room_shortname
            LEFT JOIN #__jschedule_subjects sub ON sub.short_name = s.subject_shortname
            LEFT JOIN #__jschedule_subjects ssub ON ssub.short_name = s.sub_subject_shortname
            SET
                l.class_id = c.id,
                l.teacher_id = t.id,
                l.sub_teacher_id = st.id,
                l.room_id = r.id,
                l.sub_room_id = sr.id,
                l.subject_id = sub.id,
                l.sub_subject_id = ssub.id,
                l.import_hash = s.import_hash,
                l.updated_by = " . $this->db->quote((string) $user->username) . "
            WHERE l.record_status = " . $this->db->quote(RecordStatus::EDITED->value) . "
              AND s.import_hash = " . $this->db->quote($importHash);

        $this->db->setQuery($query)->execute();
    }
}
