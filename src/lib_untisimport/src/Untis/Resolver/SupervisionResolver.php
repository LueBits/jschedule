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

use LueBits\UntisImport\Untis\DTO\Supervision;
use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Resolver\Lookup\CorridorLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;
use LueBits\UntisImport\Untis\ValueObject\SupervisionIdentity;

final readonly class SupervisionResolver
{
    public function __construct(
        private TeacherLookup $teacherLookup,
        private CorridorLookup $corridorLookup,
        private TimeSlotLookup $timeSlotLookup,
    ) {}

    public function resolve(
        Supervision $supervision
    ): ResolvedSupervision {
        $weekday = $supervision->weekday;

        if ($weekday === null && $supervision->date !== null) {
            $weekday = Weekday::fromIsoWeekday(
                (int) $supervision->date->format('N')
            );
        }

        $identity = new SupervisionIdentity(
            $supervision->corridorShortName,
            $supervision->period,
            $supervision->teacherShortName,
            $supervision->type,
            $supervision->weekday,
            $supervision->date
        );
        
        return new ResolvedSupervision(
            identity: $identity,
            rawSupervision: $supervision,

            teacher: $supervision->teacherShortName !== ''
                ? $this->teacherLookup->get(
                    $supervision->teacherShortName
                )
                : null,

            substituteTeacher: $supervision->substituteTeacherShortName !== null
                ? $this->teacherLookup->get(
                    $supervision->substituteTeacherShortName
                )
                : null,

            corridor: $this->corridorLookup->get(
                $supervision->corridorShortName
            ),

            timeSlot: $this->timeSlotLookup->get(
                $weekday,
                $supervision->period,
            ),
        );
    }
}
