<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\ValueObject\LessonChanges;

final readonly class DetectedLessonChanges
{
    public function __construct(
        public ?ProjectedLesson $lesson,
        public LessonChanges $changes,
        public ProjectedLesson $referenceLesson,
    ) {}
}
