<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\ValueObject\LessonChanges;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class ResolvedSubstitution
{
    public function __construct(
        public DateTimeImmutable $date,

        public LessonChanges $changes,
        public LessonIdentity $identity, // TODO $identity entfernen?

        public ?Teacher $teacher,
        public ?Teacher $substituteTeacher,

        public ?Subject $subject,
        public ?Subject $substituteSubject,

        public ?Room $room,
        public ?Room $substituteRoom,

        public ?SchoolClass $class,

        public TimeSlot $timeSlot,
    ) {
    }
}
