<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;

final readonly class RegularLessonIndex
{
    /**
     * @param array<string, ResolvedLesson> $lessons
     */
    public function __construct(
        private array $lessons,
    ) {
    }

    public function has(
        LessonIdentity $identity,
    ): bool {
        return isset(
            $this->lessons[$identity->toHash()]
        );
    }

    public function get(
        LessonIdentity $identity,
    ): ?ResolvedLesson {
        return $this->lessons[
            $identity->toHash()
        ] ?? null;
    }
}
