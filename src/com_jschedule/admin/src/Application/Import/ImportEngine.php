<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

defined('_JEXEC') or die;

use Lenne\UntisImport\UntisImport;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportLog;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportStatus;
use Lenne\Component\JSchedule\Administrator\Domain\Service\ImportMergeService;
use Lenne\Component\JSchedule\Administrator\Domain\Service\LessonStageImporter;
use Lenne\Component\JSchedule\Administrator\Domain\Service\MasterDataSynchronizer;
use Lenne\Component\JSchedule\Administrator\Domain\Service\SupervisionStageImporter;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\ZipExtractor;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ImportLogRepositoryInterface;
use DateTimeImmutable;

final class ImportEngine
{
    public function __construct(
        private ZipExtractor $extractor,
        private MasterDataSynchronizer $masterDataSynchronizer,
        private LessonStageImporter $lessonStageImporter,
        private SupervisionStageImporter $supervisionStageImporter,
        private ImportLogRepositoryInterface $logRepo,
    ) {}

    public function import(string $zipPath, int $year, int $calendarWeek): ImportResult
    {
        // TODO: get active backend user from session
        $creator = '';
        $importLog = $this->createImportMetaData($zipPath, $creator);
        $importId = $this->logRepo->save($importLog);

        $directory = $this->extractor->extract($zipPath);

        $untis = UntisImport::fromDirectory($directory);

        $lessonSubs = $untis->getLessonSubstitutions($calendarWeek, $year);
        $superSubs  = $untis->getSupervisionSubstitutions($calendarWeek, $year);

        $lessonSubstitutionsCount= count($lessonSubs);
        $supervisionCount= count($superSubs);

        // 1. Stammdaten synchronisieren
        $this->masterDataSynchronizer->sync(
            $lessonSubs,
            $superSubs,
        );

        // 2. Stage persistieren
        $this->lessonStageImporter->import(
            $lessonSubs,
            $importLog->importHash,
            $creator,
        );

        $this->supervisionStageImporter->import(
            $superSubs,
            $importLog->importHash,
            $creator,
        );

        // 3. SQL Merge
        $this->lessonMergeService->merge($importHash);
        $this->supervisionMergeService->merge($importHash);

        return ImportResult::success(
            year: $year,
            calendarWeek: $calendarWeek,
            lessonSubstitutions: $lessonSubstitutionsCount,
            supervisionSubstitutions: $supervisionCount,
            mergedEntries: count($merged),
            logId: $logId,
        );
    }

    private static function createImportMetaData(string $sourceFile, string $creator): ImportLog
    {
        return new ImportLog(
            id: null,
            startedAt: new DateTimeImmutable(),
            endedAt: null,
            sourceFile: $sourceFile,
            status: ImportStatus::RUNNING,
            entriesCount: 0,
            createdBy: $creator
        );
    }
}
