<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;

final readonly class SubstitutionResolver
{
    public function __construct(
        private WeekProjectionResolver $weekProjectionResolver,
        private LessonComparisonService $comparisonService,
        private SubstitutionProjectionResolver $projectionResolver,
    ) {}

    /**
     * @return ResolvedSubstitution[]
     */
    public function resolve(
        iterable $resolvedLessons,
        int $calendarWeek,
        int $year,
    ): array {
        $projectedLessons = $this
            ->weekProjectionResolver
            ->project(
                $resolvedLessons,
                $calendarWeek,
            );

        $regularIndex = (
            new RegularLessonIndexBuilder()
        )->build(
            $resolvedLessons,
            $calendarWeek,
        );

        $substitutions = [];

        foreach ($projectedLessons as $projectedLesson) {
            $changes = $this
                ->comparisonService
                ->detectChanges(
                    $projectedLesson,
                    $regularIndex,
                );

            if ($changes === null) {
                continue;
            }

            $substitutions[] = $this
                ->projectionResolver
                ->resolve(
                    changes: $changes,
                    year: $year,
                    calendarWeek: $calendarWeek,
                );
        }

        return $substitutions;
    }
}
