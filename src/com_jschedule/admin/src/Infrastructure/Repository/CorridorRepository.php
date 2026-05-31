<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;

defined('_JEXEC') or die;

final class CorridorRepository extends AbstractMasterDataRepository implements CorridorRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_corridors';
    }
}
