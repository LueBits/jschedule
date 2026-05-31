<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface SupervisionRepositoryInterface
{
    public function save(array $entries): void;

    public function findByDate(\DateTimeImmutable $date): array;
}
