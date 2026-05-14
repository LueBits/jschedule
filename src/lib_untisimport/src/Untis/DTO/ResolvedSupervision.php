<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

final readonly class ResolvedSupervision
{
    public function __construct(
        public Supervision $rawSupervision,

        public ?Teacher $teacher,
        public ?Teacher $substituteTeacher,

        public Corridor $corridor,
        
        public ?TimeSlot $timeSlot,
    ) {}
}
