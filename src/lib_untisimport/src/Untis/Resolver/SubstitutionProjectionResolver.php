<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\DetectedLessonChanges;
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;

final readonly class SubstitutionProjectionResolver
{
    public function __construct(
        private WeekDateResolver $dateResolver,
    ) {}

    public function resolve(
        DetectedLessonChanges $changes,
        int $year,
        int $calendarWeek,
    ): ResolvedSubstitution {
        $lesson = $changes->projectedLesson->lesson;

        $reference = $changes->referenceLesson;

        $date = $this->dateResolver->resolve(
            year: $year,
            calendarWeek: $calendarWeek,
            weekday: $lesson->timeSlot->weekDay,
        );

        return new ResolvedSubstitution(
            date: $date,

            changes: $changes->changes,

            identity: $lesson->identity,

            timeSlot: $lesson->timeSlot,

            class: $lesson->class,

            teacher: $reference?->teacher,
            substituteTeacher: $lesson->teacher,

            subject: $reference?->subject,
            substituteSubject: $lesson->subject,

            room: $reference?->room,
            substituteRoom: $lesson->room,
        );
    }
}
