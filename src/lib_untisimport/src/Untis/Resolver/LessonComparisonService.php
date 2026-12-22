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

use LueBits\UntisImport\Untis\DTO\DetectedLessonChanges;
use LueBits\UntisImport\Untis\DTO\ProjectedLesson;
use LueBits\UntisImport\Untis\Enum\LessonChangeType;
use LueBits\UntisImport\Untis\ValueObject\LessonChanges;

final readonly class LessonComparisonService
{
    public function detectChanges(
        ProjectedLesson $cancelled,
        RegularLessonIndex $regularLessons,
    ): ?DetectedLessonChanges {
        $substitution = $regularLessons->get(
            $cancelled->lesson->identity,
        );

        $changes = new LessonChanges();

        /*
         * Entfall
         */
        if ($substitution === null) {
            $changes = $changes->add(
                LessonChangeType::Cancelled,
            );

            return new DetectedLessonChanges(
                lesson: null,
                changes: $changes,
                referenceLesson: $cancelled,
            );
        }

        $changes = $this->detectTeacherChanges(
            lesson: $substitution,
            reference: $cancelled,
            changes: $changes,
        );

        $changes = $this->detectRoomChanges(
            lesson: $substitution,
            reference: $cancelled,
            changes: $changes,
        );

        $changes = $this->detectSubjectChanges(
            lesson: $substitution,
            reference: $cancelled,
            changes: $changes,
        );

        if ($changes->isEmpty()) {
            return null;
        }

        return new DetectedLessonChanges(
            lesson: $substitution,
            changes: $changes,
            referenceLesson: $cancelled,
        );
    }

    private function detectTeacherChanges(
        ProjectedLesson $lesson,
        ProjectedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceTeacher = $reference->lesson->teacher?->shortName;
        $actualTeacher = $lesson
            ->lesson
            ->teacher?->shortName;

        if ($referenceTeacher !== $actualTeacher) {
            return $changes->add(
                LessonChangeType::TeacherChanged,
            );
        }

        return $changes;
    }

    private function detectRoomChanges(
        ProjectedLesson $lesson,
        ProjectedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceRoom = $reference->lesson->room?->shortName;

        $actualRoom = $lesson
            ->lesson
            ->room?->shortName;

        if ($referenceRoom !== $actualRoom) {
            return $changes->add(
                LessonChangeType::RoomChanged,
            );
        }

        return $changes;
    }

    private function detectSubjectChanges(
        ProjectedLesson $lesson,
        ProjectedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceSubject = $reference->lesson->subject?->shortName;

        $actualSubject = $lesson
            ->lesson
            ->subject?->shortName;

        if ($referenceSubject !== $actualSubject) {
            return $changes->add(
                LessonChangeType::SubjectChanged,
            );
        }

        return $changes;
    }
}
