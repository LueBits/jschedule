<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Controller;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;

/**
 * Import Controller
 *
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 * @since       0.0.9
 */
class ImportController extends FormController
{
    public function upload($key = null, $urlVar = null)
    {
        // Check for request forgeries.
        $this->checkToken();

        if (!$this->app->getIdentity()->authorise('core.admin')) {
            throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        /** @var Lenne\Component\JSchedule\Administrator\Model\ImportModel $model */
        $model = $this->getModel('import');
        try {
            if ($model->import()) {
                $this->app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_MSG_LESSONS_IMPORTED_', $model->getState('lessons', 0)));
                $this->app->enqueueMessage(Text::sprintf('COM_JSCHEDULE_MSG_SUPERVISIONS_IMPORTED_', $model->getState('supervisions', 0)));
            }
            else {
                $this->app->enqueueMessage(Text::_('COM_JSCHEDULE_MSG_IMPORT_ERROR'), 'warning');
            }
        } catch (\Exception $e) {
            $this->setMessage($e->getMessage(), 'error');
        }

        // Redirect to the list screen.
        $url = 'index.php?option=' . $this->option . '&view=' . $this->view_list . $this->getRedirectToListAppend();
        $this->setRedirect(Route::_($url, false));
    }
}
