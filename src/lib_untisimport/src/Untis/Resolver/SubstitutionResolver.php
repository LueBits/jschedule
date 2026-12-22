<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver;

use LueBits\UntisImport\Untis\DTO\ProjectedLesson;
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;

final readonly class SubstitutionResolver
{
    public function __construct(
        private WeekLessonProjector $weekLessonProjector,
        private LessonComparisonService $comparisonService,
        private SubstitutionProjectionResolver $projectionResolver,
    ) {}

    /**
     * @param ResolvedLesson[] $resolvedLessons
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

        $projectedLessons = array_filter(
            array_map(
                fn($lesson) => $this->weekLessonProjector->project($lesson, $calendarWeek),
                $lessons,
            )
        );

        $builder = new RegularLessonIndexBuilder();
        $regularIndex = $builder->build($projectedLessons);
        $cancelledLessons = $this->getCancalled($projectedLessons);

        $substitutions = [];

        foreach ($cancelledLessons as $cancelledLesson) {
            $changes = $this
                ->comparisonService
                ->detectChanges(
                    $cancelledLesson,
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

    /**
     * @param ProjectedLesson[] &$lessons
     * @return ProjectedLesson[]
     */
    private function getCancalled(array &$lessons): array
    {
        $result = [];
        foreach ($lessons as $lesson) {
            if ($lesson === null) {
                continue;
            }

            if ($lesson->isCancelled()) {
                $result[] = $lesson;
            }
        }

        return $result;
    }
}
