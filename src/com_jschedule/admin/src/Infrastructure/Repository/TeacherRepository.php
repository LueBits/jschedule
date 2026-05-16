<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class TeacherRepository extends AbstractMasterDataRepository implements TeacherRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_teachers';
    }
}
