<?php
    
/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;

/**
 * HelloWorld View
 *
 * @since  0.0.1
 */
class JScheduleViewSchedule extends HtmlView
{
    /**
     * View form
     *
     * @var         form
     */
    protected $form = null;
    protected $canDo;

    /**
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // Get the Data
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');
        $this->script = $this->get('Script');

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule', 'schedule', $this->item->id);

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JError::raiseError(500, implode('<br />', $errors));

            return false;
        }

        // Set the toolbar
        $this->addToolBar();

        // Display the template
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function addToolBar()
    {
        $input = Factory::getApplication()->input;

        // Hide Joomla Administrator Main menu
        $input->set('hidemainmenu', true);

        $isNew = ($this->item->id == 0);

        if ($isNew) {
            $title = Text::_('COM_JSCHEDULE_SCHEDULE_NEW');
        } else {
            $title = Text::_('COM_JSCHEDULE_SCHEDULE_EDIT');
        }

        // $document = Factory::getDocument();
        // $document->addScript(Uri::root() . "administrator/components/com_jschedule"
        //                                   . "/views/schedule/submitbutton.js", 
        //                                   array('version' => 'auto'));
        ToolbarHelper::title($title, 'schedule');
        if (($isNew && $this->canDo->get('core.create')) || (!$isNew && $this->canDo->get('core.edit'))) {
            ToolbarHelper::save('schedule.save');
        }
        ToolbarHelper::cancel(
            'schedule.cancel',
            $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE'
        );
        Text::script('COM_JSCHEDULE_PATTERN_ERROR_HOUR');
    }
}
