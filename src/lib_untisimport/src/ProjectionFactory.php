<?php

/**
 * @package     JSchedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport;

use LueBits\UntisImport\Untis\Resolver\LessonComparisonService;
use LueBits\UntisImport\Untis\Resolver\SubstitutionProjectionResolver;
use LueBits\UntisImport\Untis\Resolver\SubstitutionResolver;
use LueBits\UntisImport\Untis\Resolver\WeekDateResolver;
use LueBits\UntisImport\Untis\Resolver\WeekLessonProjector;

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