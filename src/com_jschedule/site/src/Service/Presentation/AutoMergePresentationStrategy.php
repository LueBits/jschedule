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

use LueBits\Component\JSchedule\Site\DTO\CoupledLesson;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;
use LueBits\Component\JSchedule\Site\Service\Formatter\PeriodLabelFormatter;

final class AutoMergePresentationStrategy implements LessonPresentationStrategyInterface
{
    public function __construct(
        private readonly PeriodLabelFormatter $periodLabelFormatter,
    ) {}

    /**
     * @param CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $coupledGroups = $this->groupCoupledLessons($lessons);

        $result = [];

        foreach ($coupledGroups as $group) {
            array_push($result, ...$this->autoMergeGroup($group));
        }

        return $result;
    }

    /**
     * @param CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    private function autoMergeGroup(array $lessons): array
    {
        usort($lessons, function (CoupledLesson $a, CoupledLesson $b): int {
            $keyDiff = $this->getStructureKey($a) <=> $this->getStructureKey($b);
            return $keyDiff !== 0 ? $keyDiff : $a->period <=> $b->period;
        });

        $merged = [];
        $current = null;

        foreach ($lessons as $lesson) {

            if ($current === null) {
                $current = $this->startNewBlock($lesson);
                continue;
            }

            if ($this->canMerge($current['last'], $lesson)) {
                $current['lessons'][] = $lesson;
                $current['last'] = $lesson;
                continue;
            }

            $merged[] = $this->finalize($current);
            $current = $this->startNewBlock($lesson);
        }

        if ($current !== null) {
            $merged[] = $this->finalize($current);
        }

        return $merged;
    }

    private function startNewBlock(CoupledLesson $lesson): array
    {
        return [
            'lessons' => [$lesson],
            'last' => $lesson,
        ];
    }

    private function canMerge(CoupledLesson $a, CoupledLesson $b): bool
    {
        return
            $a->period + 1 === $b->period
            && $this->isStructurallyEqual($a, $b);
    }

    private function getStructureKey(CoupledLesson $l): string
    {
        return implode('|', [
            $l->lessonNumber ?? '',
            $l->classLabel ?? '',
            $l->subject ?? '',
            $l->teacher ?? '',
            $l->room ?? '',
        ]);
    }

    private function isStructurallyEqual(CoupledLesson $a, CoupledLesson $b): bool
    {
        return $this->getStructureKey($a) === $this->getStructureKey($b);
    }

    private function finalize(array $block): PresentedLesson
    {
        /** @var CoupledLesson[] $lessons */
        $lessons = $block['lessons'];

        $base = $lessons[0];

        $important = !empty(array_filter($lessons, fn($l) => $l->important));
        $periods = array_map(
            fn($l) => $l->period,
            $lessons
        );

        return new PresentedLesson(
            id: spl_object_id($base),
            isImportant: $important,
            date: $base->date,
            periodLabel: $this->periodLabelFormatter->format($periods),
            periods: $periods,
            classLabel: $base->classLabel,
            classes: $base->classes,
            subject: $base->subject,
            subSubject: $base->subSubject,
            teacher: $base->teacher,
            subTeacher: $base->subTeacher,
            room: $base->room,
            subRoom: $base->subRoom,
            hint: $base->hint,
            recordStatus: $base->recordStatus,
        );
    }

    /**
     * reuse existing logic
     */
    private function groupCoupledLessons(array $lessons): array
    {
        $groups = [];

        foreach ($lessons as $lesson) {

            if ($lesson->lessonNumber === null) {
                $groups[] = [$lesson];
                continue;
            }

            $key = $lesson->date
                . '_'
                . $lesson->lessonNumber
                . '_'
                . $lesson->coupling;

            $groups[$key][] = $lesson;
        }

        return array_values($groups);
    }
}
