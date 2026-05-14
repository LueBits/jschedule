<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\DetectedSupervisionChanges;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervisionSubstitution;

final readonly class SupervisionSubstitutionProjectionResolver
{
    public function __construct(
        private WeekDateResolver $dateResolver,
    ) {
    }

    public function resolve(
        DetectedSupervisionChanges $changes,
        int $year,
        int $calendarWeek,
    ): ResolvedSupervisionSubstitution {
        $supervision = $changes->supervision;

        $reference = $changes->referenceSupervision;

        $date = $this->dateResolver->resolve(
            year: $year,
            calendarWeek: $calendarWeek,
            weekday: $supervision->timeSlot->weekday,
        );

        return new ResolvedSupervisionSubstitution(
            date: $date,

            changes: $changes->changes,

            timeSlot: $supervision->timeSlot,

            corridor: $supervision->corridor,

            teacher: $reference?->teacher,
            substituteTeacher: $supervision->teacher,
        );
    }
}
