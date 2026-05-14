<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\ValueObject\LessonChanges;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class SubstitutionEntry
{
    public function __construct(
        public LessonIdentity $identity,
        public LessonChanges $changes,

        public ProjectedLesson $lesson,
        public ?ResolvedLesson $referenceLesson,

        public ?string $note = null,
    ) {
    }
}
