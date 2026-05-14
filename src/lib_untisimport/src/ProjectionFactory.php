<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\Resolver\LessonResolver;
use Lenne\UntisImport\Untis\Resolver\Lenne\UntisImport\Untis\Resolver\WeekProjectionResolver;
use Lenne\UntisImport\Untis\Resolver\UntisResolver;

final class ProjectionFactory
{
    public static function create(): ProjectionResolver
    {
        $weekProjector = new WeekProjectionResolver(
            new WeekLessonProjector(),
        );

        $comparison = new LessonComparisonService();

        $substitutions = new SubstitutionPlanResolver();

        return new ProjectionResolver(
            weekProjector: $weekProjector,
            comparison: $comparison,
            substitutions: $substitutions,
        );
    }
}