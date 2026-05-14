<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\ValueObject;

use Lenne\UntisImport\Untis\Enum\SupervisionChangeType;

final readonly class SupervisionChanges
{
    public function __construct(
        private int $flags = 0,
    ) {
    }

    public function add(
        SupervisionChangeType $type,
    ): self {
        return new self(
            $this->flags | $type->value,
        );
    }

    public function has(
        SupervisionChangeType $type,
    ): bool {
        return (
            $this->flags & $type->value
        ) !== 0;
    }

    public function isEmpty(): bool
    {
        return $this->flags === 0;
    }

    public function toInt(): int
    {
        return $this->flags;
    }
}
