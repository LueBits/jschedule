<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\SchoolClass;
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
                teacher: $teacher,
                room: $room,
                subject: $subject,
                class: $class,
                timeSlot: $this->timeSlotLookup->get(
                    $lesson->weekday,
                    $lesson->period,
                ),
                rawLesson: $lesson,
            );
        } catch (\Exception $e) {
            var_dump($lesson);
            var_dump($e);
            throw $e;
        }
    }
}
