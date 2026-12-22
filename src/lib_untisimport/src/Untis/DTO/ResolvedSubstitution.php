<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\DTO;

use DateTimeImmutable;
use LueBits\UntisImport\Untis\ValueObject\LessonChanges;
use LueBits\UntisImport\Untis\ValueObject\SubstitutionIdentity;

final readonly class ResolvedSubstitution
{
    public function __construct(
        public DateTimeImmutable $date,
        public SubstitutionIdentity $identity,

        public LessonChanges $changes,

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
