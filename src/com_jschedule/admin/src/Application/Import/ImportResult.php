<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

use DateTimeImmutable;

final readonly class ImportResult
{
    private function __construct(
        public bool $success,

        public int $year,
        public int $calendarWeek,

        public int $lessonSubstitutions,
        public int $supervisionSubstitutions,

        public int $mergedEntries,

        public ?int $logId,

        public array $messages,

        public \DateTimeImmutable $executedAt,
    ) {}

    public static function success(
        int $year,
        int $calendarWeek,
        int $lessonSubstitutions,
        int $supervisionSubstitutions,
        int $mergedEntries,
        ?int $logId = null,
        array $messages = [],
    ): self {
        return new self(
            success: true,
            year: $year,
            calendarWeek: $calendarWeek,
            lessonSubstitutions: $lessonSubstitutions,
            supervisionSubstitutions: $supervisionSubstitutions,
            mergedEntries: $mergedEntries,
            logId: $logId,
            messages: $messages,
            executedAt: new \DateTimeImmutable(),
        );
    }

    public static function failure(
        int $year,
        int $calendarWeek,
        array $messages,
        ?int $logId = null,
    ): self {
        return new self(
            success: false,
            year: $year,
            calendarWeek: $calendarWeek,
            lessonSubstitutions: 0,
            supervisionSubstitutions: 0,
            mergedEntries: 0,
            logId: $logId,
            messages: $messages,
            executedAt: new \DateTimeImmutable(),
        );
    }
}
