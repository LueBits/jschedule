<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\DTO\ProjectedSupervision;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;
use Lenne\UntisImport\Untis\Reader\UntisReader;
use Lenne\UntisImport\Untis\Resolver\SubstitutionResolver;
use Lenne\UntisImport\Untis\Resolver\SupervisionProjectionResolver;
use Lenne\UntisImport\Untis\Resolver\UntisResolver;
use Lenne\UntisImport\Untis\Resolver\WeekDateResolver;

final readonly class UntisImport
{
    private function __construct(
        private iterable $lessons,
        private iterable $supervisions,
        private UntisReader $reader,
        private UntisResolver $resolver,
        private SubstitutionResolver $substitutionResolver,
        private SupervisionProjectionResolver $supervisionResolver,
    ) {}

    public static function fromDirectory(
        string $directory
    ): self {
        $reader = ReaderFactory::createFromDirectory($directory);
        $lessons = iterator_to_array($reader->readLessons());
        $supervisions = iterator_to_array($reader->readSupervisions());
        $dateResolver = new WeekDateResolver();

        return new self(
            lessons: $lessons,
            supervisions: $supervisions,
            reader: $reader,
            resolver: ResolverFactory::create($reader),
            substitutionResolver: ProjectionFactory::create(),
            supervisionResolver: new SupervisionProjectionResolver($dateResolver)
        );
    }

    /**
     * @return ResolvedSubstitution[]
     */
    public function getLessonSubstitutions(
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
     * @return ProjectedSupervision[]
     */
    public function getSupervisionSubstitutions(
        int $calendarWeek,
        int $year,
    ): array {

        return $this->supervisionResolver->resolve(
            resolvedSupervisions: $this->getResolvedSupervisions(),
            calendarWeek: $calendarWeek,
            year: $year,
        );
    }

    /**
     * @return ResolvedLesson[]
     */
    private function getResolvedLessons(): array
    {
        return $this->resolver->resolveLessons(
            iterator_to_array($this->lessons)
        );
    }

    /**
     * @return ResolvedSupervision[]
     */
    private function getResolvedSupervisions(): array
    {
        return $this->resolver->resolveSupervisions(
            iterator_to_array($this->supervisions)
        );
    }
}
