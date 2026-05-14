<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;

final readonly class RegularSupervisionIndexBuilder
{
    /**
     * @param ResolvedSupervision[] $supervisions
     */
    public function build(
        array $supervisions,
    ): RegularSupervisionIndex {
        $indexed = [];

        foreach ($supervisions as $supervision) {
            if (!$supervision->rawSupervision->isBasePlan()) {
                continue;
            }

            $indexed[
                $supervision->identity->toHash()
            ] = $supervision;
        }

        return new RegularSupervisionIndex($indexed);
    }
}
