<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Site\DTO\CoupledLesson;
use LueBits\Component\JSchedule\Site\DTO\RawLesson;
use LueBits\Component\JSchedule\Site\Service\Formatter\ClassLabelFormatter;

final readonly class CoupledLessonAggregator
{
    public function __construct(
        private ClassLabelFormatter $classLabelFormatter,
    ) {}

    /**
     * @param RawLesson[] $lessons
     *
     * @return CoupledLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $grouped = [];
        $lessonNumber = 0;

        foreach ($lessons as $lesson) {
            $effectiveLessonNumber = empty($lesson->lessonNumber) ? --$lessonNumber : $lesson->lessonNumber;
            $key = $this->buildGroupingKey($lesson, $effectiveLessonNumber);

            $grouped[$key][] = $lesson;
        }

        $result = [];

        foreach ($grouped as $groupLessons) {

            $result[] = $this->createCoupledLesson($groupLessons);
        }

        usort(
            $result,
            static fn(
                CoupledLesson $a,
                CoupledLesson $b
            ) => $a->period <=> $b->period
        );

        return $result;
    }

    private function buildGroupingKey(RawLesson $lesson, int $lessonNumber): string
    {
        return implode(':', [

            $lesson->date,

            $lesson->period,

            $lessonNumber,

            $lesson->coupling,

            $lesson->teacher,
            $lesson->subTeacher,

            $lesson->subject,
            $lesson->subSubject,

            $lesson->room,
            $lesson->subRoom,

            $lesson->recordStatus,

            $lesson->hint,
        ]);
    }

    /**
     * @param RawLesson[] $lessons
     */
    private function createCoupledLesson(array $lessons): CoupledLesson
    {
        $baseLesson = $lessons[0];

        $classes = array_map(
            static fn(RawLesson $lesson): string
            => (string) $lesson->class,
            $lessons
        );
        $important = !empty(array_filter($lessons, fn($l) => $l->important));

        sort($classes);

        return new CoupledLesson(
            date: $baseLesson->date,

            period: $baseLesson->period,

            lessonNumber: $baseLesson->lessonNumber,

            coupling: $baseLesson->coupling,

            classes: $classes,

            classLabel: $this->classLabelFormatter
                ->format($classes),

            subject: $baseLesson->subject,
            subSubject: $baseLesson->subSubject,

            teacher: $baseLesson->teacher,
            subTeacher: $baseLesson->subTeacher,

            room: $baseLesson->room,
            subRoom: $baseLesson->subRoom,

            hint: $baseLesson->hint,

            recordStatus: $baseLesson->recordStatus,

            important: $important,
        );
    }
}
