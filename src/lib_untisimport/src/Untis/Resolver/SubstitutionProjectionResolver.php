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
        $lesson = $changes->lesson?->lesson;

        $reference = $changes->referenceLesson->lesson;
        $identity = $reference->identity;

        $date = $this->dateResolver->resolve(
            year: $year,
            calendarWeek: $calendarWeek,
            weekday: $reference->timeSlot->weekday,
        );

        return new ResolvedSubstitution(
            date: $date,
            identity: $identity,

            changes: $changes->changes,

            timeSlot: $reference->timeSlot,

            class: $reference->class,

            teacher: $reference->teacher,
            substituteTeacher: $lesson?->teacher,

            subject: $reference->subject,
            substituteSubject: $lesson?->subject,

            room: $reference->room,
            substituteRoom: $lesson?->room,
        );
    }
}
