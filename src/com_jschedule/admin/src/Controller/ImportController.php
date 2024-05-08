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
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;
//use Joomla\CMS\Router\Route;
use Joomla\Archive\Zip;

/**
 * Import Controller
 *
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 * @since       0.0.9
 */
class ImportController extends FormController   // TODO Maybe BaseController is enough
{
    public function upload($key = null, $urlVar = null)
    {
        $app = Factory::getApplication();
        $input = $app->input;
        var_dump($input->files);
        die();
    }
}
