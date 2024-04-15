<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\View\Schedule;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');


use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFactoryInterface;
use Joomla\CMS\Helper\ContentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Object\CMSObject;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;
use Lenne\Component\JSchedule\Administrator\Helper\JScheduleHelper;

/**
 * Main "Hello World" Admin View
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

    protected $script;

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
        $app        = Factory::getApplication();
        $user       = $this->getCurrentUser();
        $this->state = $this->get('State');
        $this->item = $this->get('Item');
        $this->form = $this->get('Form');
        // todo state is empty, why?
        // $params     = $state->get('params');
        $schedule   = [];

        // $this->form  = Factory::getContainer()->get(
        //     FormFactoryInterface::class)->createForm("details", array("control" => "options"));
        // $this->form->loadFile("schedule", false);
        // // $this->form  = $this->get('Form');
        // $this->item  = $this->get('Item');
        // $this->state = $this->get('State');
        $this->script = $this->get('Script');
        $this->canDo = ContentHelper::getActions('com_jschedule', 'schedule', $this->item->id);

        $this->addToolbar();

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
        $this->app->getInput()->set('hidemainmenu', true);

        $isNew   = ($this->item->id == 0);
        $canDo   = $this->canDo;
        $toolbar = Toolbar::getInstance();

        ToolbarHelper::title($isNew ? Text::_('COM_JSCHEDULE_SCHEDULE_NEW') : Text::_('COM_JSCHEDULE_SCHEDULE_EDIT'), 'clock');

        if (($isNew && $canDo->get('core.create')) || (!$isNew && $canDo->get('core.edit'))) {
            $toolbar->apply('schedule.apply');
            $toolbar->save('schedule.save');
        }

        // @todo | ? : Do we need save2new, save2copy?

        $toolbar->cancel('schedule.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
        $toolbar->help('Scheduled_Tasks:_Edit');





        // $document = $this->getDocument();
        // $wa = $document->getWebAssetManager();
        // $wa->registerAndUseScript('field.category-change', 'layouts/joomla/form/field/category-change.min.js', [], ['defer' => true], ['core'])
        // ->useScript('webcomponent.core-loader');
        // $document->addScript(Uri::root() . "administrator/components/com_jschedule"
        //                                    . "/tmpl/schedule/submitbutton.js", array('version' => 'auto'));

        Text::script('COM_JSCHEDULE_PATTERN_ERROR_HOUR');
    }
}
