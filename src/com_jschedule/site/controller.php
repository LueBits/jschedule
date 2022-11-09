<?php
    use Joomla\CMS\MVC\Controller\BaseController;
    use Joomla\CMS\Session\Session;
    use Joomla\CMS\Language\Text;
    use Joomla\CMS\Response\JsonResponse;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');
/**
 * HelloWorld Component Controller
 *
 * @since  0.0.1
 */
class JScheduleController extends BaseController
{
    public function updateSchedule()
    {
        if (!Session::checkToken('get')) {
            echo new JsonResponse(null, Text::_('JINVALID_TOKEN'), true);
        } else {
            parent::display();
        }
    }
}
