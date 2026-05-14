<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\DetectedSupervisionChanges;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\UntisImport\Untis\Enum\SupervisionChangeType;
use Lenne\UntisImport\Untis\ValueObject\SupervisionChanges;

final readonly class SupervisionComparisonService
{
    public function detectChanges(
        ResolvedSupervision $supervision,
        RegularSupervisionIndex $regularSupervisions,
    ): ?DetectedSupervisionChanges {
        $reference = $regularSupervisions->get(
            $supervision->identity,
        );

        $changes = new SupervisionChanges();

        /*
         * Entfall
         */
        if ($supervision->rawSupervision->isCancellation()) {
            $changes = $changes->add(SupervisionChangeType::Cancelled);
        }

        /*
         * Vertretung
         */
        if ($supervision->rawSupervision->isSubstitution()) {
            $changes = $changes->add(SupervisionChangeType::Added);
        }

        /*
         * Ohne Referenz
         * sind keine Vergleichsänderungen möglich.
         */
        if ($reference === null) {
            return $changes->isEmpty()
                ? null
                : new DetectedSupervisionChanges(
                    supervision: $supervision,
                    changes: $changes,
                    referenceSupervision: null,
                );
        }

        $changes = $this->detectTeacherChanges(
            supervision: $supervision,
            reference: $reference,
            changes: $changes,
        );

        if ($changes->isEmpty()) {
            return null;
        }

        return new DetectedSupervisionChanges(
            supervision: $supervision,
            changes: $changes,
            referenceSupervision: $reference,
        );
    }

    private function detectTeacherChanges(
        ResolvedSupervision $supervision,
        ResolvedSupervision $reference,
        SupervisionChanges $changes,
    ): SupervisionChanges {
        $referenceTeacher = $reference->teacher?->shortName;
        $actualTeacher = $supervision
            ->teacher?->shortName;

        if ($referenceTeacher !== $actualTeacher) {
            return $changes->add(
                SupervisionChangeType::TeacherChanged,
            );
        }

        return $changes;
    }
}
