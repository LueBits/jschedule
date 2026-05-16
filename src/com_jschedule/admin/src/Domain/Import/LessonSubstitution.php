<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;

final readonly class LessonSubstitution
{
    public function __construct(
        public string $identity,

        public DateTimeImmutable $date,
        public int $period,

        public ?string $classShortName,

        public ?string $teacherShortName,
        public ?string $substituteTeacherShortName,

        public ?string $subjectShortName,
        public ?string $substituteSubjectShortName,

        public ?string $roomShortName,
        public ?string $substituteRoomShortName,
    ) {}

    public function toArray(): array
    {
        return [
            'identity'                       => $this->identity,
            'date'                           => $this->date->format('Y-m-d'),
            'period'                         => $this->period,
            'class_shortname'                => $this->classShortName,
            'teacher_shortname'              => $this->teacherShortName,
            'substitute_teacher_shortname'   => $this->substituteTeacherShortName,
            'subject_shortname'              => $this->subjectShortName,
            'substitute_subject_shortname'   => $this->substituteSubjectShortName,
            'room_shortname'                 => $this->roomShortName,
            'substitute_room_shortname'      => $this->substituteRoomShortName,
        ];
    }
}
