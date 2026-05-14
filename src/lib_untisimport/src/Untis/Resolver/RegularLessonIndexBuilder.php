<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\Enum\WeekState;

final readonly class RegularLessonIndexBuilder
{
    /**
     * @param ResolvedLesson[] $lessons
     */
    public function build(
        array $lessons,
        int $calendarWeek,
    ): RegularLessonIndex {
        $indexed = [];

        foreach ($lessons as $lesson) {
            if (!$lesson->rawLesson->isRegularLesson()) {
                continue;
            }

            $state = $lesson
                ->rawLesson
                ->weekPattern
                ->getStateForWeek($calendarWeek);

            if ($state !== WeekState::Active) {
                continue;
            }

            $indexed[
                $lesson->identity->toHash()
            ] = $lesson;
        }

        return new RegularLessonIndex($indexed);
    }
}
