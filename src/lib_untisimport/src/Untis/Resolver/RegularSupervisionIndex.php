<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\UntisImport\Untis\ValueObject\SupervisionIdentity;

final readonly class RegularSupervisionIndex
{
    /**
     * @param array<string, ResolvedSupervision> $supervision
     */
    public function __construct(
        private array $supervision,
    ) {
    }

    public function has(
        SupervisionIdentity $identity,
    ): bool {
        return isset(
            $this->supervision[$identity->toHash()]
        );
    }

    public function get(
        SupervisionIdentity $identity,
    ): ?ResolvedSupervision {
        return $this->supervision[
            $identity->toHash()
        ] ?? null;
    }
}
