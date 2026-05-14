<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\Resolver\LessonComparisonService;
use Lenne\UntisImport\Untis\Resolver\SubstitutionProjectionResolver;
use Lenne\UntisImport\Untis\Resolver\SubstitutionResolver;
use Lenne\UntisImport\Untis\Resolver\WeekDateResolver;
use Lenne\UntisImport\Untis\Resolver\WeekProjectionResolver;

final class ProjectionFactory
{
    public static function create(
    ): SubstitutionResolver {
        return new SubstitutionResolver(
            weekProjectionResolver:
                new WeekProjectionResolver(),

            comparisonService:
                new LessonComparisonService(),

            projectionResolver:
                new SubstitutionProjectionResolver(
                    new WeekDateResolver(),
                ),
        );
    }
}