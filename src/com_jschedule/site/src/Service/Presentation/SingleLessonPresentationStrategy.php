<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service\Presentation;

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Site\DTO\CoupledLesson;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;
use LueBits\Component\JSchedule\Site\Service\Formatter\PeriodLabelFormatter;

final readonly class SingleLessonPresentationStrategy implements LessonPresentationStrategyInterface
{
    public function __construct(
        private PeriodLabelFormatter $periodLabelFormatter,
    ) {}

    /**
     * @param CoupledLesson[] $lessons
     *
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $presented = [];

        foreach ($lessons as $lesson) {
            $presented[] = $this->mapLesson($lesson);
        }

        return $presented;
    }

    private function mapLesson(CoupledLesson $lesson): PresentedLesson
    {
        return new PresentedLesson(
            id: spl_object_id($lesson),

            isImportant: $lesson->important,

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
}
