<?php
    use Joomla\CMS\Helper\ContentHelper;
    use Joomla\CMS\Language\Text;
    use Joomla\CMS\Factory;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * JSchedule component helper.
 *
 * @param   string  $submenu  The name of the active view.
 *
 * @return  void
 *
 * @since   1.6
 */
abstract class JScheduleHelper extends ContentHelper
{
    /**
     * Configure the Linkbar.
     *
     * @return Bool
     */

    public static function addSubmenu($submenu)
    {
        JHtmlSidebar::addEntry(
            Text::_('COM_JSCHEDULE_SUBMENU_MANAGEMENT'),
            'index.php?option=com_jschedule&view=management',
            $submenu == 'manage'
        );

        JHtmlSidebar::addEntry(
            Text::_('COM_JSCHEDULE_SUBMENU_SCHEDULES'),
            'index.php?option=com_jschedule',
            $submenu == 'schedules'
        );

        JHtmlSidebar::addEntry(
            Text::_('COM_JSCHEDULE_SUBMENU_HINTS'),
            'index.php?option=com_jschedule&view=hints',
            $submenu == 'hints'
        );

        JHtmlSidebar::addEntry(
            Text::_('COM_JSCHEDULE_SUBMENU_SUPERVISIONS'),
            'index.php?option=com_jschedule&view=supervisions',
            $submenu == 'supervisions'
        );

        // Set some global property
        $document = Factory::getDocument();
        $document->addStyleDeclaration('.icon-48-helloworld ' .
            '{background-image: url(../media/com_helloworld/images/tux-48x48.png);}');
    }
}