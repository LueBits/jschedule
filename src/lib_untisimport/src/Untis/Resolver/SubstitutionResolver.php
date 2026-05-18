<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;

final readonly class SubstitutionResolver
{
    public function __construct(
        private WeekLessonProjector $weekLessonProjector,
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
        // array_map benötigt ein Array
        $lessons = is_array($resolvedLessons)
            ? $resolvedLessons
            : iterator_to_array($resolvedLessons);

        $projectedLessons =
            array_map(
                fn($lesson) => $this->weekLessonProjector->project($lesson, $calendarWeek),
                $lessons,
            );

        $builder = new RegularLessonIndexBuilder();
        $regularIndex = $builder->build(
            $resolvedLessons,
            $calendarWeek,
        );

        $substitutions = [];

        foreach ($projectedLessons as $projectedLesson) {
            if ($projectedLesson === null) {
                continue;
            }
            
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
