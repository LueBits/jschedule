<?php

namespace Lenne\Component\JSchedule\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Factory;

/**
 * @package     Joomla.Site
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2020 John Smith. All rights reserved.
 * @license     GNU General Public License version 3; see LICENSE
 */

 trait AuthHelper {
    public function configureAthentification()
    {
        /** @var SiteApplication $app */
        $app = Factory::getApplication();
        $params = $app->getParams();

        $auth_user = $params->get('schedule_user');
        $auth_pass = $params->get('schedule_password');
        $this->validUser = array($auth_user => $auth_pass);

        if (strlen($auth_pass) == 0) {
            $app->setUserState('login.verified', 'true');
        }
    }

    public function isVerified(): bool 
    {
        /** @var SiteApplication $app */
        $app = Factory::getApplication();
        $verified = $app->getUserState('login.verified', 'false');
        if ($verified == 'false') {
            return false;
        }
        return true;
    }
 }
