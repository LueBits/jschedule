<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\ValueObject\SupervisionChanges;
use Lenne\UntisImport\Untis\ValueObject\SupervisionIdentity;

final readonly class ResolvedSupervisionSubstitution
{
    public function __construct(
        public DateTimeImmutable $date,

        public SupervisionChanges $changes,

        public TimeSlot $timeSlot,
        public Corridor $corridor,
        public ?Teacher $teacher,
        public ?Teacher $substituteTeacher,
    ) {}
}
