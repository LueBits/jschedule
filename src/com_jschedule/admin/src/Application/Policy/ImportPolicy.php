<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Policy;

final readonly class ImportPolicy
{
    public function __construct(
        public bool $protectPast,
        public int $offsetDays,
        public bool $forceOverwrite = false,
    ) {}
}
