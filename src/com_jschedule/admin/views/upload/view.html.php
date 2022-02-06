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
 * HelloWorld View
 *
 * @since  0.0.1
 */
class JScheduleViewUpload extends JViewLegacy
{
    /**
     * View form
     *
     * @var         form
     */
    protected $form = null;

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
        //$this->form = $this->get('Form');
        // Check for errors.
        // if (count($errors = $this->get('Errors'))) {
        //     JError::raiseError(500, implode('<br />', $errors));
        //
        //     return false;
        // }

        // Set the toolbar
        $this->addToolBar();

        $model = $this->getModel();
        //echo $model->getMsg();

          $this->setLayout("error");
        // Display the template
        parent::display($tpl);

        // Set the document
//        $this->setDocument();
//echo $this->getLayout();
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
      $app = JFactory::getApplication();
        $input = $app->input;

        // Hide Joomla Administrator Main menu
        $input->set('hidemainmenu', true);

        $title = JText::_('COM_JSCHEDULE_MANAGER_EDIT_EDIT');

        $url = JRoute::_('index.php?option=com_jschedule', false);
        //$app->redirect($url);

        JToolBarHelper::title($title, 'upload');
        JToolBarHelper::back('JTOOLBAR_BACK', $url);
    }
}
