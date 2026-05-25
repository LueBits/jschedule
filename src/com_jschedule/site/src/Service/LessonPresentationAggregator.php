<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Site\DTO\PresentedLesson;
use Lenne\Component\JSchedule\Site\DTO\RawLesson;

final class LessonPresentationAggregator
{
    /**
     * @param RawLesson[] $lessons
     *
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $presented = [];

        foreach ($lessons as $lesson) {
            $presented[] = $this->mapSingleLesson($lesson);
        }

        return $presented;
    }

    private function mapSingleLesson(
        RawLesson $lesson
    ): PresentedLesson {
        return new PresentedLesson(
            id: $lesson->id,
            isCritical: false,  // TODO: short notice changes should mark the substitution critical
            date: $lesson->date,

            periodLabel: (string) $lesson->period,

            periods: [
                $lesson->period,
            ],

            class: $lesson->class,
            subject: $lesson->subject,
            subSubject: $lesson->subSubject,

            teacher: $lesson->teacher,
            subTeacher: $lesson->subTeacher,

            room: $lesson->room,
            subRoom: $lesson->subRoom,

            hint: $lesson->hint,

            recordStatus: $lesson->recordStatus,
        );
    }
}