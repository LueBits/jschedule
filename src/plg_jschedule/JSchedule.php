<?php

/**
 * @copyright   Copyright (C) 2005 - 2013 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later.
 */

defined('_JEXEC') or die();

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
        JLoader::registerNamespace('Mustache', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne'. DIRECTORY_SEPARATOR . 'Mustache');
//        JLoader::registerAlias('Engine', '\\Mustache\\Mustache_Engine');
        JLoader::registerNamespace('Untisimport', JPATH_LIBRARIES . DIRECTORY_SEPARATOR . 'Lenne' . DIRECTORY_SEPARATOR . 'Untisimport');
    }
}
