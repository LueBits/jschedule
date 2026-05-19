<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface ScheduleRepositoryInterface
{
    public function findAll(array $filters = []): array;

    public function findById(int $id): ?object;

    public function save(array $data): bool;

    public function delete(int $id): bool;
}
