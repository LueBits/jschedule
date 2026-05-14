<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\Untis\Import\Untis\SubstitutionType;
use Lenne\UntisImport\Untis\DTO\ProjectedSupervision;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;

final readonly class SupervisionProjectionResolver
{
    public function __construct(
        private WeekDateResolver $dateResolver,
    ) {}

    public function project(
        ResolvedSupervision $supervision,
        int $calendarWeek,
        int $year,
    ): ProjectedSupervision {
        $date = match ($supervision->rawSupervision->type) {
            SubstitutionType::Regular => $this->dateResolver->resolve(
                year: $year,
                calendarWeek: $calendarWeek,
                weekday: $supervision->rawSupervision->weekday,
            ),

            default => $supervision->rawSupervision->date,
        };

        return new ProjectedSupervision(
            date: $date,
            type: $supervision->rawSupervision->type,
            supervision: $supervision,
        );
    }

    /**
     * @return ProjectedSupervision[]
     */
    public function resolve(
        iterable $resolvedSupervisions,
        int $calendarWeek,
        int $year,
    ): array {
        // array_map benötigt ein Array
        $supervisions = is_array($resolvedSupervisions)
            ? $resolvedSupervisions
            : iterator_to_array($resolvedSupervisions);

        return array_map(
            fn($supervision) => $this->project($supervision, $calendarWeek, $year),
            $supervisions,
        );
    }
}
