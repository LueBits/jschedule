<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;
use Lenne\UntisImport\Untis\Reader\UntisReader;
use Lenne\UntisImport\Untis\Resolver\SubstitutionResolver;
use Lenne\UntisImport\Untis\Resolver\UntisResolver;

final readonly class UntisImport
{
    private function __construct(
        private iterable $lessons,
        private UntisReader $reader,
        private UntisResolver $resolver,
        private SubstitutionResolver $substitutionResolver
    ) {}

    public static function fromDirectory(
        string $directory
    ): self {
        $reader = ReaderFactory::createFromDirectory($directory);
        $lessons = iterator_to_array($reader->readLessons());

        return new self(
            lessons: $lessons,
            reader: $reader,
            resolver: ResolverFactory::create($reader),
            substitutionResolver: ProjectionFactory::create()
        );
    }

    /**
     * @return ResolvedSubstitution[]
     */
    public function getResolvedSubstitutions(
        int $calendarWeek,
        int $year,
    ): array {

        return $this->substitutionResolver->resolve(
            resolvedLessons: $this->getResolvedLessons(),
            calendarWeek: $calendarWeek,
            year: $year,
        );
    }

    /**
     * @return ResolvedLesson[]
     */
    public function getResolvedLessons(): array
    {
        return $this->resolver->resolveLessons(
            iterator_to_array($this->lessons)
        );
    }

    /**
     * @return ResolvedSupervision[]
     */
    public function getResolvedSupervisions(): array
    {
        return $this->resolver->resolveSupervisions(
            iterator_to_array($this->reader->readSupervisions())
        );
    }
}
