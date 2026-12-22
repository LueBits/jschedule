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

use LueBits\UntisImport\Untis\DTO\DetectedLessonChanges;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;
use LueBits\UntisImport\Untis\ValueObject\SubstitutionIdentity;

final readonly class SubstitutionProjectionResolver
{
    public function __construct(
        private WeekDateResolver $dateResolver,
    ) {}

    public function resolve(
        DetectedLessonChanges $changes,
        int $year,
        int $calendarWeek,
    ): ResolvedSubstitution {
        $lesson = $changes->lesson?->lesson;

        $reference = $changes->referenceLesson->lesson;
        $identity = new SubstitutionIdentity($reference->identity,$reference->rawLesson->untisLessonId);

        $date = $this->dateResolver->resolve(
            year: $year,
            calendarWeek: $calendarWeek,
            weekday: $reference->timeSlot->weekday,
        );

        return new ResolvedSubstitution(
            date: $date,
            identity: $identity,

            changes: $changes->changes,

            timeSlot: $reference->timeSlot,

            class: $reference->class,

            teacher: $reference->teacher,
            substituteTeacher: $lesson?->teacher,

            subject: $reference->subject,
            substituteSubject: $lesson?->subject,

            room: $reference->room,
            substituteRoom: $lesson?->room,
        );
    }
}
