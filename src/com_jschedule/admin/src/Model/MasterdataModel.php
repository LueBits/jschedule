<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class MasterdataModel extends BaseDatabaseModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    public function getTeachers(): array
    {
        return $this->getContainer()
            ->get(TeacherRepositoryInterface::class)
            ->findAllWithUsage();
    }

    public function getSchoolClasses(): array
    {
        return $this->getContainer()
            ->get(SchoolClassRepositoryInterface::class)
            ->findAllWithUsage();
    }
    
    public function getSubjects(): array
    {
        return $this->getContainer()
            ->get(SubjectRepositoryInterface::class)
            ->findAllWithUsage();
    }

    public function getRooms(): array
    {
        return $this->getContainer()
            ->get(RoomRepositoryInterface::class)
            ->findAllWithUsage();
    }

    public function getCorridors(): array
    {
        return $this->getContainer()
            ->get(CorridorRepositoryInterface::class)
            ->findAllWithUsage();
    }
}
