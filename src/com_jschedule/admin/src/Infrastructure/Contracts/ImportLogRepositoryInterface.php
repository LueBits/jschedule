<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportLog;

interface ImportLogRepositoryInterface
{
    public function save(ImportLog $importLog): int;
}
