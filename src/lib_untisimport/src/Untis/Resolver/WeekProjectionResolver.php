<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ProjectedDay;
use Lenne\UntisImport\Untis\DTO\ProjectedWeek;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\Resolver\WeekLessonProjector;

final readonly class WeekProjectionResolver
{
    public function __construct(
        private WeekLessonProjector $lessonProjector = new WeekLessonProjector(),
    ) {
    }

    /**
     * @param ResolvedLesson[] $lessons
     */
    public function project(
        array $lessons,
        int $calendarWeek,
    ): ProjectedWeek {
        $projectedLessons = [];

        foreach ($lessons as $lesson) {
            $projection = $this->lessonProjector->project(
                $lesson,
                $calendarWeek,
            );

            if ($projection === null) {
                continue;
            }


             $projectedLessons[] = $projection;
        }

        $days = $this->groupByDay($projectedLessons);

        return new ProjectedWeek(
            calendarWeek: $calendarWeek,
            days: $days,
        );
    }

    /**
     * @param array<int, mixed> $lessons
     *
     * @return ProjectedDay[]
     */
    private function groupByDay(array $lessons): array
    {
        $grouped = [];

          foreach ($lessons as $lesson) {
            $weekday = $lesson->lesson->timeSlot->weekday;

            $key = $weekday->value;

            $grouped[$key] ??= [];

            $grouped[$key][] = $lesson;
        }

        ksort($grouped);

        $days = [];

        foreach ($grouped as $weekday => $dayLessons) {
            usort(
                $dayLessons,
                static fn ($a, $b): int =>
                    $a->lesson->timeSlot->periodNumber
                    <=>
                    $b->lesson->timeSlot->periodNumber,
            );

               $days[] = new ProjectedDay(
                weekday: $dayLessons[0]->lesson->timeSlot->weekday,
                lessons: $dayLessons,
            );
        }

        return $days;
    }
}
