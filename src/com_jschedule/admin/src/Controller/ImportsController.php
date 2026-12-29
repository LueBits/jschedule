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

use DateTimeImmutable;
use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareInterface;
use LueBits\Component\JSchedule\Administrator\Application\Import\ImportEngine;
use LueBits\Component\JSchedule\Administrator\Application\Import\ImportResult;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\ImportLog;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\ImportStatus;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\ImportLogRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\FileUploadService;
use LueBits\Component\JSchedule\Administrator\Application\Policy\PolicyFactory;
use Throwable;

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

        $file = $this->input->files->get('zip_file');
        try {
            $zipPath = $uploadService->uploadZip($file);
        } catch (Throwable $e) {
            $this->app->enqueueMessage(
                $e->getMessage(),
                CMSApplicationInterface::MSG_ERROR
            );

            $this->setRedirect(
                Route::_('index.php?option=com_jschedule&view=imports', false)
            );

            return;
        }

        /** @var ImportEngine $importEngine */
        $importEngine = $container->get(
            ImportEngine::class
        );

        /** @var ImportLogRepositoryInterface $logRepo */
        $logRepo = $container->get(ImportLogRepositoryInterface::class);

        $user = $this->app->getIdentity();
        $creator = (string) $user->username;

        // Use provided $creator (login name) and $updateToday flag
        $importLog = $this->createImportMetaData(sourceFile: $file['name'], creator: $creator);
        $id        = $logRepo->save($importLog);
        $importLog = $importLog->withId($id);

        $cutoffDate = $this->getCutoffDate($container);

        /** @var ImportResult $result */
        $result = $importEngine->import($zipPath, $importLog->importHash, $cutoffDate, $creator);

        if ($result->success) {
            $importLog->entriesCount = $result->mergedSubstitutions + $result->mergedSupervisions;
            $importLog->status = ImportStatus::SUCCESS;
            $importLog->endedAt = new DateTimeImmutable();

            $this->app->enqueueMessage(
                Text::sprintf('COM_JSCHEDULE_IMPORT_SUCCESS_SUBSTITUTIONS', $result->mergedSubstitutions)
            );
            $this->app->enqueueMessage(
                Text::sprintf('COM_JSCHEDULE_IMPORT_SUCCESS_SUPERVISIONS', $result->mergedSupervisions)
            );
        } else {
            $importLog->status = ImportStatus::FAILED;
            $importLog->endedAt = new DateTimeImmutable();

            $errorMessage = Text::_('COM_JSCHEDULE_IMPORT_FAILED');
            if (!empty($result->messages)) {
                $errorMessage .= ' ' . implode(' ', $result->messages);
            }

            $this->app->enqueueMessage(
                $errorMessage,
                CMSApplicationInterface::MSG_ERROR
            );
        }

        $logRepo->save($importLog);

        $this->setRedirect(
            'index.php?option=com_jschedule&view=imports'
        );
    }

    private function getCutoffDate($container): DateTimeImmutable
    {
        /** @var PolicyFactory $factory */
        $factory = $container->get(PolicyFactory::class);
        $updateToday = $this->input->getBool('update_today', false);

        $policy = $factory->createImportPolicy();
        $cutoffDate = new DateTimeImmutable('today');
        if ($policy->protectPast) {
            $cutoffDate = $cutoffDate->modify('+1 day');
        } elseif (!$updateToday) {
            $cutoffDate = $cutoffDate->modify("-{$policy->offsetDays} day");
        }

        return $cutoffDate;
    }

    private static function createImportMetaData(string $sourceFile, string $creator): ImportLog
    {
        return new ImportLog(
            id: null,
            startedAt: new DateTimeImmutable(),
            endedAt: null,
            sourceFile: $sourceFile,
            status: ImportStatus::RUNNING,
            entriesCount: 0,
            createdBy: $creator
        );
    }
}
