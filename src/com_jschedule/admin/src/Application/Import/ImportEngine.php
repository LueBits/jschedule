<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

defined('_JEXEC') or die;

use Lenne\UntisImport\UntisImport;
use Lenne\Component\JSchedule\Administrator\Domain\Service\ImportMergeService;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\ZipExtractor;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ImportLogRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;

final class ImportEngine
{
    public function __construct(
        private ZipExtractor $extractor,
        private ImportMergeService $mergeService,
        private ScheduleRepositoryInterface $scheduleRepo,
        private ImportLogRepositoryInterface $logRepo,
    ) {}

    public function import(string $zipPath, int $year, int $calendarWeek): ImportResult
    {
        $directory = $this->extractor->extract($zipPath);

        $untis = UntisImport::fromDirectory($directory);

        $lessonSubs = $untis->getLessonSubstitutions($calendarWeek, $year);
        $superSubs  = $untis->getSupervisionSubstitutions($calendarWeek, $year);


        // 1. Stammdaten synchronisieren
        $this->masterDataSynchronizer->sync(
            $lessonSubs,
            $superSubs,
        );

        // 2. Stage persistieren
        $this->lessonStageImporter->import(
            $importHash,
            $lessonSubs,
        );

        $this->supervisionStageImporter->import(
            $importHash,
            $superSubs,
        );

        // 3. SQL Merge
        $this->lessonMergeService->merge($importHash);
        $this->supervisionMergeService->merge($importHash);

        return ImportResult::success(
            year: $year,
            calendarWeek: $calendarWeek,
            lessonSubstitutions: count($lessonSubs),
            supervisionSubstitutions: count($superSubs),
            mergedEntries: count($merged),
            logId: $logId,
        );
    }
}
