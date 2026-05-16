<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;

defined('_JEXEC') or die;

final class SchoolClassRepository extends AbstractMasterDataRepository implements SchoolClassRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_classes';
    }
}

