<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

defined('_JEXEC') or die;

use Lenne\UntisImport\UntisImport;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportLog;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportStatus;
use Lenne\Component\JSchedule\Administrator\Domain\Import\MergeResult;
use Lenne\Component\JSchedule\Administrator\Domain\Service\LessonMergeService;
use Lenne\Component\JSchedule\Administrator\Domain\Service\LessonStageImporter;
use Lenne\Component\JSchedule\Administrator\Domain\Service\MasterDataSynchronizer;
use Lenne\Component\JSchedule\Administrator\Domain\Service\SupervisionMergeService;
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
        private LessonMergeService $lessonMergeService,
        private SupervisionMergeService $supervisionMergeService,
        private ImportLogRepositoryInterface $logRepo,
    ) {}

    public function import(string $zipPath, int $year, int $calendarWeek): ImportResult
    {
        // TODO: user from current backend session
        $creator = '';
        $importLog = $this->createImportMetaData($zipPath, $creator);
        $id  = $this->logRepo->save($importLog);
        $importLog = $importLog->withId($id);

        // --- Extraktion & Parsing ---
        try {
            $directory = $this->extractor->extract($zipPath);
            $untis     = UntisImport::fromDirectory($directory);
            $lessonSubs = $untis->getLessonSubstitutions($calendarWeek, $year);
            $superSubs  = $untis->getSupervisionSubstitutions($calendarWeek, $year);
        } catch (\Throwable $e) {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();
            $this->logRepo->save($importLog);

            return ImportResult::failure(
                year: $year,
                calendarWeek: $calendarWeek,
                messages: ['ZIP konnte nicht verarbeitet werden: ' . $e->getMessage()],
                logId: $id,
            );
        }

        $lessonSubstitutionsCount = count($lessonSubs);
        $supervisionCount         = count($superSubs);

        // --- Stammdaten & Stage ---
        try {
            $this->masterDataSynchronizer->sync($lessonSubs, $superSubs);

            $this->lessonStageImporter->import($lessonSubs, $importLog->importHash, $creator);
            $this->supervisionStageImporter->import($superSubs, $importLog->importHash, $creator);
        } catch (\Throwable $e) {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();
            $this->logRepo->save($importLog);

            return ImportResult::failure(
                year: $year,
                calendarWeek: $calendarWeek,
                messages: ['Staging fehlgeschlagen: ' . $e->getMessage()],
                logId: $id,
            );
        }

        // --- SQL Merge ---
        try {
            $lessonResult     = $this->lessonMergeService->merge($importLog->importHash);
            $supervisionResult = $this->supervisionMergeService->merge($importLog->importHash);
        } catch (\Throwable $e) {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();
            $this->logRepo->save($importLog);

            return ImportResult::failure(
                year: $year,
                calendarWeek: $calendarWeek,
                messages: ['Merge fehlgeschlagen: ' . $e->getMessage()],
                logId: $id,
            );
        }

        $importLog->status = ImportStatus::SUCCESS;
        $importLog->endedAt = new DateTimeImmutable();
        $this->logRepo->save($importLog);

        return ImportResult::success(
            year: $year,
            calendarWeek: $calendarWeek,
            lessonSubstitutions: $lessonSubstitutionsCount,
            supervisionSubstitutions: $supervisionCount,
            mergedEntries: $lessonResult->total() + $supervisionResult->total(),
            logId: $id,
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
