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

            $currentYear = (int) date('Y');
            $currentWeek = (int) date('W');

            /** @var ImportResult $result */
            $result = $importEngine->import(
                $zipPath,
                $currentYear,
                $currentWeek
            );
            if ($result->success) {
                $this->app->enqueueMessage(
                    Text::_('COM_JSCHEDULE_IMPORT_SUCCESS')
                );
            } else {
                $this->app->enqueueMessage(
                    Text::_('COM_JSCHEDULE_IMPORT_FAILED'),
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
