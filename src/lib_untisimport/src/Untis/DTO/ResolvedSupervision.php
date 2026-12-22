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
use LueBits\UntisImport\Untis\ValueObject\SupervisionIdentity;

final readonly class ResolvedSupervision
{
    public function __construct(
        public SupervisionIdentity $identity,
        public Supervision $rawSupervision,

        public ?Teacher $teacher,
        public ?Teacher $substituteTeacher,

        public Corridor $corridor,
        
        public ?TimeSlot $timeSlot,
    ) {}
}
