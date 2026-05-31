<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;
use Lenne\UntisImport\Untis\ValueObject\SupervisionIdentity;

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
