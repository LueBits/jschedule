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
}
