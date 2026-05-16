<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;

defined('_JEXEC') or die;

final class RoomRepository extends AbstractMasterDataRepository implements RoomRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_rooms';
    }
}
