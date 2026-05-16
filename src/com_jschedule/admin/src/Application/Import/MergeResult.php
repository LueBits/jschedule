<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import;

final class MergeResult
{
    public function __construct(
        public array $insert,
        public array $conflicts,
        public array $ignored,
    ) {}
}
