<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service\Presentation;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Site\DTO\CoupledLesson;
use Lenne\Component\JSchedule\Site\DTO\PresentedLesson;
use Lenne\Component\JSchedule\Site\Service\Formatter\PeriodLabelFormatter;

// TODO: implement
final class AutoMergePresentationStrategy implements LessonPresentationStrategyInterface
{
    public function __construct(
        private readonly PeriodLabelFormatter $periodLabelFormatter,
    ) {}

    /**
     * @var CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $presented = [];

        foreach ($lessons as $lesson) {
            $presented[] = new PresentedLesson(
                id: $lesson->lessonNumber,

                isCritical: false,

                date: $lesson->date,

                periodLabel: $this->periodLabelFormatter
                    ->format([$lesson->period]),

                periods: [
                    $lesson->period,
                ],

                classLabel: $lesson->classLabel,
                classes: $lesson->classes,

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

        return $presented;
    }
}
