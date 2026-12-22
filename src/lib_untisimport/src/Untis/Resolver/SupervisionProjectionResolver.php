<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver;

use LueBits\UntisImport\Untis\DTO\ProjectedSupervision;
use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;
use LueBits\UntisImport\Untis\Enum\SubstitutionType;

final readonly class SupervisionProjectionResolver
{
    public function __construct(
        private WeekDateResolver $dateResolver,
    ) {}

    public function project(
        ResolvedSupervision $supervision,
        int $calendarWeek,
        int $year,
    ): ProjectedSupervision {
        $date = match ($supervision->rawSupervision->type) {
            SubstitutionType::BasePlan => $this->dateResolver->resolve(
                year: $year,
                calendarWeek: $calendarWeek,
                weekday: $supervision->rawSupervision->weekday,
            ),

            default => $supervision->rawSupervision->date,
        };

        return new ProjectedSupervision(
            date: $date,
            type: $supervision->rawSupervision->type,
            supervision: $supervision,
        );
    }

    /**
     * @return ProjectedSupervision[]
     */
    public function resolve(
        iterable $resolvedSupervisions,
        int $calendarWeek,
        int $year,
    ): array {
        // array_map benötigt ein Array
        $supervisions = is_array($resolvedSupervisions)
            ? $resolvedSupervisions
            : iterator_to_array($resolvedSupervisions);

        return array_values(array_map(
            fn($supervision) => $this->project($supervision, $calendarWeek, $year),
            $supervisions,
        ));
    }
}
