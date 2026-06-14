<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\DI\ContainerAwareInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class MasterdataController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_MASTERDATA';

    public function save()
    {
        $this->checkToken();
        $this->checkAccess();

        $id = $this->input->post->getInt('id');
        $layout = $this->input->post->getString('layout');
        $url = 'index.php?option=com_jschedule&view=masterdata&layout=' . $layout;

        if (empty($id)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_NO_ID'), 'warning');
            $this->setRedirect($url);

            return;
        }
        if (empty($layout)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), 'error');
            $this->setRedirect($url);

            return;
        }

        $teachers = $this->input->post->get('teacher', [], 'array');
        if (empty($teachers) || empty($teachers[$id])) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), 'error');
            $this->setRedirect($url);

            return;
        }

        $text = 'COM_JSCHEDULE';
        switch ($layout) {
            case 'teachers':
                $this->updateTeacher($id, $teachers[$id]['first_name'], $teachers[$id]['last_name']);
                $text = 'COM_JSCHEDULE_TEACHER_UPDATED';
                break;

            default:
                # code...
                break;
        }

        $this->app->enqueueMessage(Text::_($text));
        $this->setRedirect($url);
    }

    public function delete()
    {
        $this->checkToken();
        $this->checkAccess();

        $id = $this->input->post->getInt('id');
        $layout = $this->input->post->getString('layout');
        $url = 'index.php?option=com_jschedule&view=masterdata&layout=' . $layout;

        if (empty($id)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_NO_ID'), 'warning');
            $this->setRedirect($url);

            return;
        }
        if (empty($layout)) {
            $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MASTERDATA_CORRUPTED_DATA'), 'error');
            $this->setRedirect($url);

            return;
        }

        $text = 'COM_JSCHEDULE';
        switch ($layout) {
            case 'teachers':
                $this->deleteTeacher($id);
                $text = 'COM_JSCHEDULE_TEACHER_DELETED';
                break;

            default:
                # code...
                break;
        }

        $this->app->enqueueMessage(Text::_($text));
        $this->setRedirect($url);
    }

    private function updateTeacher(int $id, string $firstName, string $lastName): void
    {
        $service = $this->getContainer()->get(TeacherRepositoryInterface::class);
        $service->updateNames($id, $firstName, $lastName);
    }

    private function deleteTeacher(int $id): void
    {
        $service = $this->getContainer()->get(TeacherRepositoryInterface::class);
        $service->delete($id);
    }
}
