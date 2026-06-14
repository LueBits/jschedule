<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface SchoolClassRepositoryInterface
{
    public function findAll(): array;
    public function findAllWithUsage(): array;
    public function upsert(array $entries): void;
    public function updateLongName(int $id, ?string $longName): void;
    public function delete(int $id): void;
}
