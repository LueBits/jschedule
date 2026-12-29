<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Language\Text;
use Joomla\DI\ContainerAwareInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class MasterdataController extends BaseController implements ContainerAwareInterface
{
    private const BASE_URL = 'index.php?option=com_jschedule&view=masterdata&src=';
    protected $text_prefix = 'COM_JSCHEDULE_MASTERDATA';

    public function save(): void
    {
        $this->checkToken();
        $this->checkAccess();

        $id     = $this->input->post->getInt('id');
        $source = $this->input->post->getString('src');
        $items  = $this->input->post->get('item', [], 'array');
        $url    = self::BASE_URL . $source;

        if (!$this->validateRequest($source, $id)) {
            return;
        }

        if (empty($items[$id])) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), 'error');
            $this->setRedirect($url);
            return;
        }

        $text = match ($source) {
            'teachers' => 'COM_JSCHEDULE_TEACHER_UPDATED',
            'rooms' => 'COM_JSCHEDULE_ROOM_UPDATED',
            'corridors' => 'COM_JSCHEDULE_CORRIDOR_UPDATED',
            'subjects' => 'COM_JSCHEDULE_SUBJECT_UPDATED',
            'classes' => 'COM_JSCHEDULE_SCHOOL_CLASS_UPDATED',
            default => throw new \InvalidArgumentException("Unknown source: $source"),
        };

        match ($source) {
            'teachers' => $this->updateTeacher($id, $items[$id]['first_name'], $items[$id]['last_name']),
            'rooms' => $this->updateRoom($id, $items[$id]['long_name']),
            'corridors' => $this->updateCorridor($id, $items[$id]['long_name']),
            'subjects' => $this->updateSubject($id, $items[$id]['long_name']),
            'classes' => $this->updateSchoolClass($id, $items[$id]['long_name']),
        };

        $this->app->enqueueMessage(Text::_($text));
        $this->setRedirect($url);
    }

    public function delete(): void
    {
        $this->checkToken();
        $this->checkAccess();

        $id     = $this->input->post->getInt('id');
        $source = $this->input->post->getString('src');
        $url    = self::BASE_URL . $source;

        if (!$this->validateRequest($source, $id)) {
            return;
        }

        $text = match ($source) {
            'teachers' => 'COM_JSCHEDULE_TEACHER_DELETED',
            'rooms' => 'COM_JSCHEDULE_ROOM_DELETED',
            'corridors' => 'COM_JSCHEDULE_CORRIDOR_DELETED',
            'subjects' => 'COM_JSCHEDULE_SUBJECT_DELETED',
            'classes' => 'COM_JSCHEDULE_SCHOOL_CLASS_DELETED',
            default => throw new \InvalidArgumentException("Unknown source: $source"),
        };

        match ($source) {
            'teachers' => $this->deleteTeacher($id),
            'rooms' => $this->deleteRoom($id),
            'corridors' => $this->deleteCorridor($id),
            'subjects' => $this->deleteSubject($id),
            'classes' => $this->deleteSchoolClass($id),
            default => throw new \InvalidArgumentException("Unknown source: $source"),
        };

        $this->app->enqueueMessage(Text::_($text));
        $this->setRedirect($url);
    }

    private function validateRequest(string $source, int $id): bool
    {
        $url = self::BASE_URL . $source;

        if (empty($id)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_NO_ID'), CMSApplicationInterface::MSG_WARNING);
            $this->setRedirect($url);
            return false;
        }

        if (empty($source) || !in_array($source, ['teachers', 'subjects', 'rooms', 'classes', 'corridors'], strict: true)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), CMSApplicationInterface::MSG_ERROR);
            $this->setRedirect($url);
            return false;
        }

        return true;
    }

    private function updateTeacher(int $id, string $firstName, string $lastName): void
    {
        $this->getContainer()->get(TeacherRepositoryInterface::class)->updateNames($id, $firstName, $lastName);
    }

    private function updateRoom(int $id, string $longName): void
    {
        $this->getContainer()->get(RoomRepositoryInterface::class)->updateLongName($id, $longName);
    }

    private function updateCorridor(int $id, string $longName): void
    {
        $this->getContainer()->get(CorridorRepositoryInterface::class)->updateLongName($id, $longName);
    }

    private function updateSubject(int $id, string $longName): void
    {
        $this->getContainer()->get(SubjectRepositoryInterface::class)->updateLongName($id, $longName);
    }

    private function updateSchoolClass(int $id, string $longName): void
    {
        $this->getContainer()->get(SchoolClassRepositoryInterface::class)->updateLongName($id, $longName);
    }

    private function deleteTeacher(int $id): void
    {
        $this->getContainer()->get(TeacherRepositoryInterface::class)->delete($id);
    }

    private function deleteRoom(int $id): void
    {
        $this->getContainer()->get(RoomRepositoryInterface::class)->delete($id);
    }

    private function deleteCorridor(int $id): void
    {
        $this->getContainer()->get(CorridorRepositoryInterface::class)->delete($id);
    }

    private function deleteSubject(int $id): void
    {
        $this->getContainer()->get(SubjectRepositoryInterface::class)->delete($id);
    }

    private function deleteSchoolClass(int $id): void
    {
        $this->getContainer()->get(SchoolClassRepositoryInterface::class)->delete($id);
    }
}
