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
    protected $text_prefix = 'COM_JSCHEDULE_MASTERDATA';

    public function save(): void
    {
        $this->checkToken();
        $this->checkAccess();

        $id     = $this->input->post->getInt('id');
        $source = $this->input->post->getString('src');
        $items  = $this->input->post->get('item', [], 'array');
        $url    = 'index.php?option=com_jschedule&view=masterdata&src=' . $source;

        if (!$this->validateRequest($source, $id)) {
            return;
        }

        if (empty($items[$id])) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), 'error');
            $this->setRedirect($url);
            return;
        }

        [$text] = match ($source) {
            'teachers' => [
                'COM_JSCHEDULE_TEACHER_UPDATED',
                $this->updateTeacher($id, $items[$id]['first_name'], $items[$id]['last_name']),
            ],
            'rooms' => [
                'COM_JSCHEDULE_ROOM_UPDATED',
                $this->updateRoom($id, $items[$id]['long_name']),
            ],
            'corridors' => [
                'COM_JSCHEDULE_CORRIDOR_UPDATED',
                $this->updateCorridor($id, $items[$id]['long_name']),
            ],
            'subjects' => [
                'COM_JSCHEDULE_SUBJECT_UPDATED',
                $this->updateSubject($id, $items[$id]['long_name']),
            ],
            'classes' => [
                'COM_JSCHEDULE_SCHOOL_CLASS_UPDATED',
                $this->updateSchoolClass($id, $items[$id]['long_name']),
            ],
            default => throw new \InvalidArgumentException("Unknown source: $source"),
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
        $url    = 'index.php?option=com_jschedule&view=masterdata&src=' . $source;

        if (!$this->validateRequest($source, $id)) {
            return;
        }

        [$text] = match ($source) {
            'teachers' => [
                'COM_JSCHEDULE_TEACHER_DELETED',
                $this->deleteTeacher($id),
            ],
            'rooms' => [
                'COM_JSCHEDULE_ROOM_DELETED',
                $this->deleteRoom($id),
            ],
            'corridors' => [
                'COM_JSCHEDULE_CORRIDOR_DELETED',
                $this->deleteCorridor($id),
            ],
            'subjects' => [
                'COM_JSCHEDULE_SUBJECT_DELETED',
                $this->deleteSubject($id),
            ],
            'classes' => [
                'COM_JSCHEDULE_SCHOOL_CLASS_DELETED',
                $this->deleteSchoolClass($id),
            ],
            default => throw new \InvalidArgumentException("Unknown source: $source"),
        };

        $this->app->enqueueMessage(Text::_($text));
        $this->setRedirect($url);
    }

    private function validateRequest(string $source, int $id): bool
    {
        $url = 'index.php?option=com_jschedule&view=masterdata&src=' . $source;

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
