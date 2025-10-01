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

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Access\Exception\NotAllowed;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;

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
                Factory::getApplication()->enqueueMessage(Text::_('COM_JSCHEDULE_MSG_FILE_SUCESSFULLY_IMPORTED'));
            }
        } catch (\Exception $e) {
            $this->setMessage($e->getMessage(), 'error');
        }

        // Redirect to the list screen.
        $url = 'index.php?option=' . $this->option . '&view=' . $this->view_list . $this->getRedirectToListAppend();
        $this->setRedirect(Route::_($url, false));



        //Enable error reporting.
        //error_reporting(E_ALL);
        // var_dump($_FILES);
        // //if (isset($_POST['submit'])) {
        //     $file_name = $_FILES['untisfile']['name'];
        //     $file_tmp = $_FILES['untisfile']['tmp_name'];
        //   //  move_uploaded_file($file_tmp, "uploads/" . $file_name);
        //     echo "File uploaded successfully.";
        // //}


        // $app = Factory::getApplication();
        // $input = $app->input;
        // // var_dump($input);
        // // print_r($_FILES);
        // // echo "<br>";
        // // var_dump($input->files);
        // // echo "<br>";
        // print_r($input->files->get('jform'));
        // // Retrieve file details from uploaded file, sent from upload form
        // $file = $input->files->get('untisfile');
        // print_r($file);
        // if (empty($file)) {
        //     // Reload or something like that
        //     echo Text::_('COM_JSCHEDULE_NO_FILE_ADDED');
        //     return;
        // }

        // $fileError = $file['error'];

        // die();
    }
}
