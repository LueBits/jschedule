<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface ImportLogRepositoryInterface
{
    public function create(array $data): int;

    public function existsByHash(string $hash): bool;
}
