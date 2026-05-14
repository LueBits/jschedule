<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\ValueObject;

use Lenne\UntisImport\Untis\Enum\Weekday;

final readonly class SupervisionIdentity
{
    public function __construct(
        public Weekday $weekday,
        public int $period,
        public string $corridorShortName,
    ) {}

    public function equals(self $other): bool
    {
        return $this->weekday === $other->weekday
            && $this->period === $other->period
            && $this->corridorShortName === $other->corridorShortName;
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->weekday->value,
            $this->period,
            $this->corridorShortName ?? '-',
        ]);
    }
}
