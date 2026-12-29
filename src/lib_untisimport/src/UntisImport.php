<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport;

use LueBits\UntisImport\Untis\DTO\ProjectedSupervision;
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;
use LueBits\UntisImport\Untis\Reader\DateFileReader;
use LueBits\UntisImport\Untis\Reader\UntisReader;
use LueBits\UntisImport\Untis\Resolver\SubstitutionResolver;
use LueBits\UntisImport\Untis\Resolver\SupervisionProjectionResolver;
use LueBits\UntisImport\Untis\Resolver\UntisResolver;
use LueBits\UntisImport\Untis\Resolver\WeekDateResolver;

final readonly class UntisImport
{
    private function __construct(
        private iterable $lessons,
        private iterable $supervisions,
        private UntisResolver $resolver,
        private SubstitutionResolver $substitutionResolver,
        private SupervisionProjectionResolver $supervisionResolver,
        private int $defaultYear,
        private int $defaultCalendarWeek,
    ) {}

    public static function fromDirectory(
        string $directory,
        string $encoding = 'cp1252'
    ): self {
        $reader = ReaderFactory::createFromDirectory($directory, $encoding);
        $lessons = iterator_to_array($reader->readLessons());
        $supervisions = iterator_to_array($reader->readSupervisions());
        $dateResolver = new WeekDateResolver();
        $dateReader = new DateFileReader();
        $untis = $dateReader->read($directory);

        return new self(
            lessons: $lessons,
            supervisions: $supervisions,
            resolver: ResolverFactory::create($reader),
            substitutionResolver: ProjectionFactory::create(),
            supervisionResolver: new SupervisionProjectionResolver($dateResolver),
            defaultYear: $untis['year'],
            defaultCalendarWeek: $untis['calendarWeek']
        );
    }

    /**
     * @return ResolvedSubstitution[]
     */
    public function getLessonSubstitutions(
        ?int $year = null,
        ?int $calendarWeek = null,
    ): array {
        $year ??= $this->defaultYear;
        $calendarWeek ??= $this->defaultCalendarWeek;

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
        ?int $year = null,
        ?int $calendarWeek = null,
    ): array {
        $year ??= $this->defaultYear;
        $calendarWeek ??= $this->defaultCalendarWeek;

        $resolved = array_filter(
            $this->getResolvedSupervisions(),
            fn(ResolvedSupervision $s) => !$s->rawSupervision->isBasePlan(),
        );

        return $this->supervisionResolver->resolve(
            resolvedSupervisions: $resolved,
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
