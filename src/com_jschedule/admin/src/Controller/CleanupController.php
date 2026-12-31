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
//use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\DI\ContainerAwareInterface;
use LueBits\Component\JSchedule\Administrator\Domain\Service\CleanupService;

final class CleanupController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_CLEANUP';

    public function executeCleanup(): void
    {
        $this->checkToken();
        $this->checkAdminAccess();
        $url = 'index.php?option=com_jschedule&view=cleanup';

        $date = (string) $this->input->post->getString('cutoff_date', '');
        if ($date === '') {
            $this->app->enqueueMessage(
                Text::_('COM_JSCHEDULE_CLEANUP_EMPTY_DATE'),
                CMSApplicationInterface::MSG_WARNING
            );

            $this->setRedirect(Route::_($url, false));

            return;
        }

        $cutoff = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($cutoff === false || $cutoff->format('Y-m-d') !== $date) {
            $this->app->enqueueMessage(
                Text::_('COM_JSCHEDULE_CLEANUP_INVALID_DATE'),
                CMSApplicationInterface::MSG_WARNING
            );

            $this->setRedirect(Route::_($url, false));

            return;
        }
        if ($cutoff > new DateTimeImmutable('today')) {
            $this->app->enqueueMessage(
                Text::_('COM_JSCHEDULE_CLEANUP_DATE_IN_FUTURE'),
                CMSApplicationInterface::MSG_WARNING
            );

            $this->setRedirect(Route::_($url, false));
            return;
        }


        /** @var CleanupService $service */
        $service = $this->getContainer()->get(CleanupService::class);

        $result = $service->cleanupBefore($cutoff);

        $this->app->enqueueMessage(
            Text::sprintf(
                'COM_JSCHEDULE_CLEANUP_SUCCESS',
                $result->getTotalDeleted()
            )
        );

        $this->setRedirect(Route::_($url, false));
    }
}
