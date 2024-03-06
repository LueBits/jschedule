<?php
  use Joomla\CMS\MVC\View\HtmlView;
  use Joomla\CMS\Factory;
  use Joomla\CMS\Language\Text;
  use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;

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
class JScheduleViewUpload extends HtmlView
{
  /**
   * View form
   *
   * @var         form
   */
  protected $form = null;

  /**
   * Display the uploads view
   *
   * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
   *
   * @return  void
   */
  public function display($tpl = null)
  {
    $model = $this->getModel();
    $this->count = $model->getState('upload', 0);

    $error = $this->count <= 0;
    if ($error) {
      $this->setLayout("error");
    } else {
      $this->setLayout("success");
    }
    // Set the toolbar
    $this->addToolBar($error);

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
  protected function addToolBar(bool $error)
  {
    $app = Factory::getApplication();
    $input = $app->input;

    // Hide Joomla Administrator Main menu
    $input->set('hidemainmenu', true);

    $title = $error ? Text::_('COM_JSCHEDULE_UPLOAD_ERROR') : Text::_('COM_JSCHEDULE_UPLOAD_SUCCESS');

    $url = Route::_('index.php?option=com_jschedule&view=management', false);
    //$app->redirect($url);

    ToolbarHelper::title($title, 'upload');
    ToolbarHelper::back('JTOOLBAR_BACK', $url);
  }
}
