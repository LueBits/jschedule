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

use DateTimeInterface;
use Joomla\Database\DatabaseInterface;

final readonly class CleanupService
{
    public function __construct(
        private DatabaseInterface $db,
    ) {}

    public function cleanupBefore(DateTimeInterface $cutoff): CleanupResult
    {
        $date = $cutoff->format('Y-m-d');

        $this->db->transactionStart();

        try {
            $result = new CleanupResult(
                deletedLessons: $this->deleteByDate(
                    '#__jschedule_lessons',
                    'date',
                    $date
                ),

                deletedSupervisions: $this->deleteByDate(
                    '#__jschedule_supervisions',
                    'date',
                    $date
                ),

                deletedDailyHints: $this->deleteByDate(
                    '#__jschedule_daily_hints',
                    'date',
                    $date
                ),

                deletedStageLessons: $this->deleteByDate(
                    '#__jschedule_stage_lessons',
                    'date',
                    $date
                ),

                deletedStageSupervisions: $this->deleteByDate(
                    '#__jschedule_stage_supervisions',
                    'date',
                    $date
                ),

                deletedImportLogs: $this->deleteByDate(
                    '#__jschedule_import_log',
                    'started_at',
                    $date . ' 00:00:00'
                ),
            );

            $this->db->transactionCommit();

            return $result;
        } catch (\Throwable $e) {
            $this->db->transactionRollback();

            throw $e;
        }
    }

    private function deleteByDate(
        string $table,
        string $column,
        string $cutoff
    ): int {
        $query = $this->db->createQuery()
            ->delete($this->db->quoteName($table))
            ->where(
                $this->db->quoteName($column)
                    . ' < '
                    . $this->db->quote($cutoff)
            );

        $this->db->setQuery($query)->execute();

        return $this->db->getAffectedRows();
    }
}
