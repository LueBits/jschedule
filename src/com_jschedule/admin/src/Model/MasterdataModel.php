<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class MasterdataModel extends BaseDatabaseModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    public function getTeachers(): array
    {
        return $this->getContainer()
            ->get(TeacherRepositoryInterface::class)
            ->findAllWithUsage();
    }

    public function getSubjects(): array
    {
        return $this->getContainer()
            ->get(SubjectRepositoryInterface::class)
            ->findAll();
    }

    public function getRooms(): array
    {
        return $this->getContainer()
            ->get(RoomRepositoryInterface::class)
            ->findAll();
    }
}
