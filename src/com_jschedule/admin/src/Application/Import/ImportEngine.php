<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Application\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;
use Joomla\CMS\Component\ComponentHelper;
use LueBits\UntisImport\UntisImport;
use LueBits\Component\JSchedule\Administrator\Domain\Service\LessonMergeService;
use LueBits\Component\JSchedule\Administrator\Domain\Service\LessonStageImporter;
use LueBits\Component\JSchedule\Administrator\Domain\Service\MasterDataSynchronizer;
use LueBits\Component\JSchedule\Administrator\Domain\Service\SupervisionMergeService;
use LueBits\Component\JSchedule\Administrator\Domain\Service\SupervisionStageImporter;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\TemporaryDirectory;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\ZipExtractor;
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
    ) {}

    public function import(string $zipPath, string $importHash, DateTimeImmutable $cutoffDate, string $creator = ''): ImportResult
    {
        // Parameter der Komponente laden
        $params = ComponentHelper::getParams('com_jschedule');
        $encoding = $params->get('import_encoding', 'cp1252');

        // --- Extraction & Parsing ---
        $temporaryDirectory = new TemporaryDirectory('untis_');
        $tmpDirectory = $temporaryDirectory->getPath();

        try {
            $this->extractor->extract($zipPath, $tmpDirectory, ['txt']);
            $importDirectory = self::findLessonsDir($tmpDirectory ?? throw new \RuntimeException('lesson.txt not found'));
            $untis = UntisImport::fromDirectory($importDirectory, $encoding);
            $lessonSubs = $untis->getLessonSubstitutions(year: null, calendarWeek: null);
            $superSubs = $untis->getSupervisionSubstitutions(year: null, calendarWeek: null);
        } catch (\Throwable $e) {
            self::logError($e);
            return ImportResult::failure(
                messages: ['Import fehlgeschlagen: ' . $e->getMessage()]
            );
        } finally {
            try {
                $temporaryDirectory->cleanup();
            } catch (\Throwable $cleanupError) {
                self::logError($cleanupError);
            }
        }

        // --- Stammdaten & Stage ---
        try {
            $this->masterDataSynchronizer->sync($lessonSubs, $superSubs);

            $this->lessonStageImporter->import($lessonSubs, $importHash, $creator, $cutoffDate);
            $this->supervisionStageImporter->import($superSubs, $importHash, $creator, $cutoffDate);
        } catch (\Throwable $e) {

            self::logError($e);

            return ImportResult::failure(
                messages: ['Staging fehlgeschlagen: ' . $e->getMessage()]
            );
        }

        // --- SQL Merge ---
        try {
            $lessonResult      = $this->lessonMergeService->merge($importHash, $cutoffDate);
            $supervisionResult = $this->supervisionMergeService->merge($importHash, $cutoffDate);
            $this->lessonStageImporter->clearStage($importHash);
            $this->supervisionStageImporter->clearStage($importHash);
        } catch (\Throwable $e) {

            self::logError($e);

            return ImportResult::failure(
                messages: ['Merge fehlgeschlagen: ' . $e->getMessage()]
            );
        }

        return ImportResult::success(
            lessonSubstitutions: count($lessonSubs),
            supervisionSubstitutions: count($superSubs),
            mergedSubstitutions: $lessonResult->total(),
            mergedSupervisions: $supervisionResult->total()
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

    private static function findLessonsDir(string $tempDirectory): ?string
    {
        if (file_exists($tempDirectory . DIRECTORY_SEPARATOR . 'lesson.txt')) {
            return $tempDirectory;
        }
        foreach (glob($tempDirectory . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) as $subdir) {
            $result = self::findLessonsDir($subdir);
            if ($result !== null) {
                return $result;
            }
        }
        return null;
    }
}
