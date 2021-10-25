<?php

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
class JScheduleController extends JControllerLegacy
{
    public function updateschedule()
    {
        if (!JSession::checkToken('get')) {
            echo new JResponseJson(null, JText::_('JINVALID_TOKEN'), true);
        } else {
            parent::display();
        }
    }
}
