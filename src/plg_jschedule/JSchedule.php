<?php

/**
 * @copyright   Copyright (C) 2005 - 2013 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later.
 */

defined('_JEXEC') or die();

use Joomla\CMS\Version;
/**
 * Mylib plugin class.
 *
 * @package     Joomla.plugin
 * @subpackage  System.mylib
 */
class PlgSystemJSchedule extends JPlugin
{
    /**
     * Method to register custom library.
     *
     * return  void
     */
    public function onAfterInitialise()
    {
        if (Version::MAJOR_VERSION == 3) {
            JLoader::registerNamespace('Lenne', JPATH_LIBRARIES);
            JLoader::registerNamespace('Untisimport', JPATH_LIBRARIES);
            // JLoader::registerNamespace('Mustache', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne');
            // JLoader::registerNamespace('Untisimport', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne');
        } else {
            JLoader::registerNamespace('Lenne', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne');
            JLoader::registerNamespace('Untisimport', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Untisimport');
            // JLoader::registerNamespace('Mustache', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne' . DIRECTORY_SEPARATOR . 'Mustache');
            // JLoader::registerNamespace('Untisimport', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne' . DIRECTORY_SEPARATOR . 'Untisimport');
        }
    }
}
