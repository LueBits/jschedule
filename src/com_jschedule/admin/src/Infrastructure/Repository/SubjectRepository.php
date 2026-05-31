<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;

defined('_JEXEC') or die;

final class SubjectRepository extends AbstractMasterDataRepository implements SubjectRepositoryInterface
{
    protected function getTableName(): string
    {
        return '#__jschedule_subjects';
    }
}
