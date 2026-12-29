<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Import;

defined('_JEXEC') or die;

use DateTimeImmutable;

final readonly class LessonSubstitution
{
    public function __construct(
        public string $identity,

        public DateTimeImmutable $date,
        public int $period,
        public int $lessonNumber,
        public int $coupling,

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
            'identity'                => $this->identity,
            'date'                    => $this->date->format('Y-m-d'),
            'period'                  => $this->period,
            'lesson_number'           => $this->lessonNumber,
            'coupling'                => $this->coupling,
            'class_shortname'         => $this->classShortName,
            'teacher_shortname'       => $this->teacherShortName,
            'sub_teacher_shortname'   => $this->substituteTeacherShortName,
            'subject_shortname'       => $this->subjectShortName,
            'sub_subject_shortname'   => $this->substituteSubjectShortName,
            'room_shortname'          => $this->roomShortName,
            'sub_room_shortname'      => $this->substituteRoomShortName,
        ];
    }
}
