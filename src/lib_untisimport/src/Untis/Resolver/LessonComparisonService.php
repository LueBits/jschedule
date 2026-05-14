<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\DetectedLessonChanges;
use Lenne\UntisImport\Untis\DTO\ProjectedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\Enum\LessonChangeType;
use Lenne\UntisImport\Untis\Enum\WeekState;
use Lenne\UntisImport\Untis\ValueObject\LessonChanges;

final readonly class LessonComparisonService
{
    public function detectChanges(
        ProjectedLesson $lesson,
        RegularLessonIndex $regularLessons,
    ): ?DetectedLessonChanges {
        $reference = $regularLessons->get(
            $lesson->lesson->identity,
        );

        $changes = new LessonChanges();

        /*
         * Entfall
         */
        if ($lesson->state === WeekState::Cancelled) {
            $changes = $changes->add(
                LessonChangeType::Cancelled,
            );
        }

        /*
         * Zusatzunterricht
         */
        if (
            $lesson->lesson->rawLesson->isSubstitution()
            && $lesson->state === WeekState::Active
        ) {
            $changes = $changes->add(
                LessonChangeType::Added,
            );
        }

        /*
         * Ohne Referenzunterricht
         * sind keine Vergleichsänderungen möglich.
         */
        if ($reference === null) {
            return $changes->isEmpty()
                ? null
                : new DetectedLessonChanges(
                    projectedLesson: $lesson,
                    changes: $changes,
                    referenceLesson: null,
                );
        }

        $changes = $this->detectTeacherChanges(
            lesson: $lesson,
            reference: $reference,
            changes: $changes,
        );

        $changes = $this->detectRoomChanges(
            lesson: $lesson,
            reference: $reference,
            changes: $changes,
        );

        $changes = $this->detectSubjectChanges(
            lesson: $lesson,
            reference: $reference,
            changes: $changes,
        );

        if ($changes->isEmpty()) {
            return null;
        }

        return new DetectedLessonChanges(
            projectedLesson: $lesson,
            changes: $changes,
            referenceLesson: $reference,
        );
    }

    private function detectTeacherChanges(
        ProjectedLesson $lesson,
        ResolvedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceTeacher = $reference->teacher?->shortName;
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
        ResolvedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceRoom = $reference->room?->shortName;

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
        ResolvedLesson $reference,
        LessonChanges $changes,
    ): LessonChanges {
        $referenceSubject = $reference
            ->subject?->shortName;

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
