<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface SchoolClassRepositoryInterface
{
    public function upsert(array $entries): void;
}
