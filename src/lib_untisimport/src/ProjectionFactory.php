<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\Resolver\LessonComparisonService;
use Lenne\UntisImport\Untis\Resolver\SubstitutionProjectionResolver;
use Lenne\UntisImport\Untis\Resolver\SubstitutionResolver;
use Lenne\UntisImport\Untis\Resolver\WeekDateResolver;
use Lenne\UntisImport\Untis\Resolver\WeekLessonProjector;

final class ProjectionFactory
{
    public static function create(
    ): SubstitutionResolver {
        return new SubstitutionResolver(
            weekLessonProjector:
                new WeekLessonProjector(),

            comparisonService:
                new LessonComparisonService(),

            projectionResolver:
                new SubstitutionProjectionResolver(
                    new WeekDateResolver(),
                ),
        );
    }
}