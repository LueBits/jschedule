<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;

final readonly class UntisResolver {
    public function __construct(
        private LessonResolver $lessonResolver,
    ) {}

    /**
     * @return ResolvedLesson[]
     */
    public function resolveLessons(array $lessons): array
    {
        return array_map(
            fn (Lesson $lesson) => $this->lessonResolver->resolve($lesson),
            $lessons,
        );
    }
}
