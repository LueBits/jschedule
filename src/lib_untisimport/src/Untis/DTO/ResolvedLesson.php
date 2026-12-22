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

use LueBits\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class ResolvedLesson
{
    public function __construct(
        public Lesson $rawLesson,
        public LessonIdentity $identity,
        public ?Teacher $teacher,
        public ?Room $room,
        public ?Subject $subject,
        public ?SchoolClass $class,
        public TimeSlot $timeSlot,
    ) {}
}
