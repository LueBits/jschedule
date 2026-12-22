<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport;

use LueBits\UntisImport\Untis\Reader\UntisReader;
use LueBits\UntisImport\Untis\Resolver\Lookup\SchoolClassLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\CorridorLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\RoomLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\SubjectLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TeacherLookup;
use LueBits\UntisImport\Untis\Resolver\Lookup\TimeSlotLookup;
use LueBits\UntisImport\Untis\Resolver\LessonResolver;
use LueBits\UntisImport\Untis\Resolver\SupervisionResolver;
use LueBits\UntisImport\Untis\Resolver\UntisResolver;

final class ResolverFactory
{
    public static function create(
        UntisReader $reader
    ): UntisResolver {
        $teacherLookup = new TeacherLookup(iterator_to_array($reader->readTeachers()));
        $corridorLookup = new CorridorLookup(iterator_to_array($reader->readCorridors()));
        $roomLookup = new RoomLookup(iterator_to_array($reader->readRooms()));
        $subjectLookup = new SubjectLookup(iterator_to_array($reader->readSubjects()));
        $classLookup = new SchoolClassLookup(iterator_to_array($reader->readClasses()));
        $timesLookup = new TimeSlotLookup(iterator_to_array($reader->readTimes()));

        $lessonResolver = new LessonResolver(
            teacherLookup: $teacherLookup,
            roomLookup: $roomLookup,
            subjectLookup: $subjectLookup,
            classLookup: $classLookup,
            timeSlotLookup: $timesLookup,
        );

        $supervisionResolver = new SupervisionResolver(
            teacherLookup: $teacherLookup,
            corridorLookup: $corridorLookup,
            timeSlotLookup: $timesLookup,
        );

        return new UntisResolver(
            lessonResolver: $lessonResolver,
            supervisionResolver: $supervisionResolver
        );
    }
}
