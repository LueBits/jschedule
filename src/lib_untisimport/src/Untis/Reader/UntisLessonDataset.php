<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Reader;

final class UntisLessonDataset
{
    public function __construct(
        public array $lessons,
        public array $teachers,
        public array $rooms,
        public array $subjects,
        public array $classes,
        public array $dates
    ) {}
}
