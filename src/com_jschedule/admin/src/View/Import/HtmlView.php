<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\View\Import;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFactoryInterface;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Object\CMSObject;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;
use Lenne\Component\JSchedule\Administrator\Helper\JScheduleHelper;

/**
 * Main Hint view
 *
 * @since  0.0.1
 */
class HtmlView extends BaseHtmlView
{
    /**
     * The Form object
     *
     * @var Form
     * @since  4.1.0
     */
    protected $form;

    /**
     * The active item
     *
     * @var    object
     * @since  1.5
     */
    protected $item;

    /**
     * Object containing permissions for the item
     *
     * @var    CMSObject
     * @since  1.5
     */
    protected $canDo;

    /**
     * The model state
     *
     * @var    CMSObject
     * @since  1.5
     */
    protected $state;

    /**
     * Overloads the parent constructor.
     * Just needed to fetch the Application object.
     *
     * @param   array  $config  A named configuration array for object construction.
     *                          name: the name (optional) of the view (defaults to the view class name suffix).
     *                          charset: the character set to use for display
     *                          escape: the name (optional) of the function to use for escaping strings
     *                          base_path: the parent path (optional) of the `views` directory (defaults to the
     *                          component folder) template_plath: the path (optional) of the layout directory (defaults
     *                          to base_path + /views/ + view name helper_path: the path (optional) of the helper files
     *                          (defaults to base_path + /helpers/) layout: the layout (optional) to use to display the
     *                          view
     *
     * @since  4.1.0
     * @throws \Exception
     */
    public function __construct($config = [])
    {
        $this->app = Factory::getApplication();
        parent::__construct($config);
    }

    /**
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        $this->state = $this->get('State');
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');

        // What Access Permissions does this user have? What can (s)he do?
        $this->canDo = ContentHelper::getActions('com_jschedule', 'schedule');

        $model = $this->getModel();
        $this->count = $model->getState('upload', 0);

        // $error = $this->count <= 0;
        // if ($error) {
        //     $this->setLayout("error");
        // } else {
        //     $this->setLayout("success");
        // }
        // Set the toolbar
        $this->addToolBar(false);//$error);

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
        $this->app->getInput()->set('hidemainmenu', true);

        $canDo = $this->canDo;
        $title = $error ? Text::_('COM_JSCHEDULE_UPLOAD_ERROR') : Text::_('COM_JSCHEDULE_UPLOAD_SUCCESS');

        $url = Route::_('index.php?option=com_jschedule&view=import', false);
        //$app->redirect($url);

        ToolbarHelper::title($title, 'upload');
        ToolbarHelper::back('JTOOLBAR_BACK', $url);
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_IMPORT'), 'import');

        if (($canDo->get('core.create'))) {
            ToolbarHelper::custom('import.upload', 'download', '', 'COM_JSCHEDULE_UPLOAD', false);
        }

        ToolbarHelper::cancel('import.cancel', 'JTOOLBAR_CANCEL');
    }
}
