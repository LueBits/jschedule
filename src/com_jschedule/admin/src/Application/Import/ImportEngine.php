<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;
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
use Lenne\Component\JSchedule\Administrator\Application\Policy\ImportPolicy;
use Lenne\Component\JSchedule\Administrator\Application\Policy\PolicyFactory;
use Throwable;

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
        private PolicyFactory $policyFactory,
    ) {}

    public function import(string $zipPath, bool $updateToday = false, string $creator = ''): ImportResult
    {
        // Use provided $creator (login name) and $updateToday flag
        $importLog = $this->createImportMetaData($zipPath, $creator);
        $id  = $this->logRepo->save($importLog);
        $importLog = $importLog->withId($id);

        // --- Extraktion & Parsing ---
        try {
            $directory = $this->extractor->extract($zipPath);
            $directory = self::findLessonsDir($directory) ?? throw new \RuntimeException('lessons.txt nicht gefunden');

            $untis     = UntisImport::fromDirectory($directory);
            $lessonSubs = $untis->getLessonSubstitutions(year: null, calendarWeek: null);
            $superSubs  = $untis->getSupervisionSubstitutions(year: null, calendarWeek: null);
        } catch (\Throwable $e) {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();
            $this->logRepo->save($importLog);

            self::logError($e);

            return ImportResult::failure(
                messages: ['ZIP konnte nicht verarbeitet werden: ' . $e->getMessage()],
                logId: $id,
            );
        }

        $lessonSubstitutionsCount = count($lessonSubs);
        $supervisionCount         = count($superSubs);
        $policy = $this->policyFactory->createImportPolicy();
        $cutoffDate = new DateTimeImmutable('today');
        if ($policy->protectPast) {
            $cutoffDate = $cutoffDate->modify('+1 day');
        } elseif (!$updateToday) {
            $cutoffDate = $cutoffDate->modify("-{$policy->offsetDays} day");
        }

        // --- Stammdaten & Stage ---
        try {
            $this->masterDataSynchronizer->sync($lessonSubs, $superSubs);

            $this->lessonStageImporter->import($lessonSubs, $importLog->importHash, $creator, $cutoffDate);
            $this->supervisionStageImporter->import($superSubs, $importLog->importHash, $creator, $cutoffDate);
        } catch (\Throwable $e) {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();
            $this->logRepo->save($importLog);

            self::logError($e);

            return ImportResult::failure(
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

            self::logError($e);

            return ImportResult::failure(
                messages: ['Merge fehlgeschlagen: ' . $e->getMessage()],
                logId: $id,
            );
        }

        $importLog->status = ImportStatus::SUCCESS;
        $importLog->endedAt = new DateTimeImmutable();
        $this->logRepo->save($importLog);

        return ImportResult::success(
            lessonSubstitutions: $lessonSubstitutionsCount,
            supervisionSubstitutions: $supervisionCount,
            mergedEntries: $lessonResult->total() + $supervisionResult->total(),
            logId: $id,
        );
    }

    private static function logError(Throwable $e)
    {
        error_log(
            sprintf(
                "[%s] %s in %s:%d\nTrace: %s",
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                $e->getTraceAsString()
            )
        );
    }

    private static function findLessonsDir(string $directory): ?string
    {
        if (file_exists($directory . '/lesson.txt')) {
            return $directory;
        }
        foreach (glob($directory . '/*', GLOB_ONLYDIR) as $subdir) {
            $result = self::findLessonsDir($subdir);
            if ($result !== null) {
                return $result;
            }
        }
        return null;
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
