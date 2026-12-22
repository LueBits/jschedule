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

use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\Resolver\Exception\LessonResolutionException;
use LueBits\UntisImport\Untis\Resolver\Lookup\SchoolClassLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\RoomLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\SubjectLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;
use LueBits\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class LessonResolver
{
    public function __construct(
        private TeacherLookup $teacherLookup,
        private RoomLookup $roomLookup,
        private SubjectLookup $subjectLookup,
        private SchoolClassLookup $classLookup,
        private TimeSlotLookup $timeSlotLookup,
    ) {}

    public function resolve(Lesson $lesson): ResolvedLesson
    {
        try {
            $class = null;
            $room = null;
            $subject = null;
            $teacher = null;
            if ($lesson->classShortName) {
                $class = $this->classLookup->get($lesson->classShortName);
            }
            if ($lesson->roomShortName) {
                $room = $this->roomLookup->get($lesson->roomShortName);
            }
            if ($lesson->subjectShortName) {
                $subject = $this->subjectLookup->get($lesson->subjectShortName);
            }
            if ($lesson->teacherShortName) {
                $teacher = $this->teacherLookup->get($lesson->teacherShortName);
            }
            return new ResolvedLesson(
                rawLesson: $lesson,

                identity: new LessonIdentity(
                    weekday: $lesson->weekday,
                    period: $lesson->period,
                    classShortName: $lesson->classShortName,
                    couplingId: $lesson->couplingId
                ),

                teacher: $teacher,
                room: $room,
                subject: $subject,
                class: $class,

                timeSlot: $this->timeSlotLookup->get(
                    $lesson->weekday,
                    $lesson->period,
                ),
            );
        } catch (\Exception $e) {
            throw new LessonResolutionException(
                message: $e->getMessage(),
                code: $e->getCode(),
                previous: $e,
                context: [$lesson]
            );
        }
    }
}
