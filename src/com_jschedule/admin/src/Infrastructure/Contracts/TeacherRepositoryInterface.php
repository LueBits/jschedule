<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface TeacherRepositoryInterface
{
    public function findAll(): array;
    public function findAllWithUsage(): array;
    public function upsert(array $entries): void;
    public function updateNames(int $id, ?string $fistName, ?string $lastName): void;
    public function delete(int $id): void;
}
