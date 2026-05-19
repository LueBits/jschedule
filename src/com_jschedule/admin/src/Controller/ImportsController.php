<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\DI\ContainerAwareInterface;
use Lenne\Component\JSchedule\Administrator\Application\Import\ImportEngine;
use Lenne\Component\JSchedule\Administrator\Application\Import\ImportResult;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\FileUploadService;

final class ImportsController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_IMPORTS';

    public function upload(): void
    {
        $this->checkToken();
        $this->checkAccess();

        $container = $this->getContainer();

        /** @var FileUploadService $uploadService */
        $uploadService = $container->get(
            FileUploadService::class
        );

        /** @var ImportEngine $importEngine */
        $importEngine = $container->get(
            ImportEngine::class
        );

        try {

            $file = $this->input->files->get('zip_file');

            $zipPath = $uploadService->uploadZip($file);

            $updateToday = $this->input->getBool('update_today', false);

            $user = Factory::getUser();
            $creator = (string) $user->get('username');

            /** @var ImportResult $result */
            $result = $importEngine->import($zipPath, $updateToday, $creator);
            if ($result->success) {
                $this->app->enqueueMessage(
                    Text::sprintf('COM_JSCHEDULE_IMPORT_SUCCESS', $result->mergedEntries)
                );
            } else {
                $errorMessage = Text::_('COM_JSCHEDULE_IMPORT_FAILED');
                if (!empty($result->messages)) {
                    $errorMessage .= ' ' . implode(' ', $result->messages);
                }

                $this->app->enqueueMessage(
                    $errorMessage,
                    CMSApplicationInterface::MSG_ERROR
                );
            }
        } catch (\Throwable $e) {

            $this->setMessage(
                $e->getMessage(),
                'error'
            );
        }

        $this->setRedirect(
            'index.php?option=com_jschedule&view=imports'
        );
    }

    public function cancelImport(): void
    {
        $this->setRedirect(
            'index.php?option=com_jschedule&view=imports'
        );
    }
}
