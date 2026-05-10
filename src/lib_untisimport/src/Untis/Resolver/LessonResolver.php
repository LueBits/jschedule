<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\Resolver\Lookup\SchoolClassLookup;
use Lenne\UntisImport\Untis\Resolver\Lookup\RoomLookup;
use Lenne\UntisImport\Untis\Resolver\Lookup\SubjectLookup;
use Lenne\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use Lenne\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;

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
        return new ResolvedLesson(
            teacher: $this->teacherLookup->get($lesson->teacherShortName),
            room: $this->roomLookup->get($lesson->roomShortName),
            subject: $this->subjectLookup->get($lesson->subjectShortName),
            class: $this->classLookup->get($lesson->classShortName),
            timeSlot: $this->timeSlotLookup->get(
                $lesson->weekday,
                $lesson->period,
            ),
            rawLesson: $lesson,
        );
    }
}
