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

use Joomla\CMS\Component\ComponentHelper;
use LueBits\Component\JSchedule\Site\DTO\CoupledLesson;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;
use LueBits\Component\JSchedule\Site\Service\Formatter\PeriodLabelFormatter;

final class ConfiguredGroupsPresentationStrategy implements LessonPresentationStrategyInterface
{
    private readonly string $groupPattern;

    public function __construct(
        private readonly PeriodLabelFormatter $periodLabelFormatter,
    ) {
        $params = ComponentHelper::getParams('com_jschedule');
        $this->groupPattern =  (string) $params->get('aggregation_pattern', '1+2|3+4|5+6|7+8|9+10');
    }

    /**
     * @var CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    public function aggregate(array $lessons): array
    {
        $coupledGroups = $this->groupCoupledLessons($lessons);

        $result = [];

        foreach ($coupledGroups as $group) {
            $result = array_merge(
                $result,
                $this->aggregateConfiguredGroups($group, $this->groupPattern)
            );
        }

        return $result;
    }

    /**
     * @var CoupledLesson[] $lessons
     * @return PresentedLesson[]
     */
    private function aggregateConfiguredGroups(
        array $lessons,
        string $pattern
    ): array {
        $groups = $this->parseGroupPattern($pattern);

        /**
         * Lessons nach Stunde indexieren
         */
        $indexedLessons = [];

        foreach ($lessons as $lesson) {
            $indexedLessons[$lesson->period][] = $lesson;
        }

        $presented = [];

        foreach ($groups as $groupPeriods) {

            $groupLessons = [];

            foreach ($groupPeriods as $period) {
                if (!isset($indexedLessons[$period])) {
                    continue;
                }

                foreach ($indexedLessons[$period] as $lesson) {
                    $groupLessons[] = $lesson;
                }
            }

            /**
             * Keine Stunden in dieser Gruppe
             */
            if ($groupLessons === []) {
                continue;
            }

            /**
             * Gruppe darstellen
             */
            $presented[] = $this->createGroupedLesson(
                $groupLessons,
                $groupPeriods
            );
        }

        return $presented;
    }

    /**
     * Beispiel:
     *
     * 1,2|3|4,5
     *
     * =>
     *
     * [
     *   [1,2],
     *   [3],
     *   [4,5]
     * ]
     */
    private function parseGroupPattern(
        string $pattern
    ): array {
        $groups = explode('|', $pattern);

        return array_map(
            static function (string $group): array {
                return array_map(
                    'intval',
                    explode(',', $group)
                );
            },
            $groups
        );
    }

    /**
     * @param CoupledLesson[] $lessons
     */
    private function createGroupedLesson(
        array $lessons,
        array $groupPeriods
    ): PresentedLesson {
        
        $baseLesson = $lessons[0];
        $important = !empty(array_filter($lessons, fn($l) => $l->important));

        return new PresentedLesson(
            id: spl_object_id($baseLesson),

            isImportant: $important,

            date: $baseLesson->date,

            periodLabel: $this->periodLabelFormatter->format(
                $groupPeriods
            ),

            periods: $groupPeriods,

            classLabel: $baseLesson->classLabel,
            classes: $baseLesson->classes,

            subject: $baseLesson->subject,
            subSubject: $baseLesson->subSubject,

            teacher: $baseLesson->teacher,
            subTeacher: $baseLesson->subTeacher,

            room: $baseLesson->room,
            subRoom: $baseLesson->subRoom,

            hint: $baseLesson->hint,

            recordStatus: $baseLesson->recordStatus,
        );
    }

     /**
     * @param CoupledLesson[] $lessons
     */
    private function groupCoupledLessons(array $lessons): array
    {
        $groups = [];

        foreach ($lessons as $lesson) {

            // kein coupling -> eigene Gruppe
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
