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

        $merged = $this->mergeService->merge($lessonSubs, $superSubs);

        $this->scheduleRepo->save($merged);

        $logId = $this->logRepo->logSuccess(
            lessons: count($lessonSubs),
            supervisions: count($superSubs),
            merged: count($merged),
        );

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