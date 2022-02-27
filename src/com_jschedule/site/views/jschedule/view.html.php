<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

require_once('MustacheFactory.php');

/**
 * HTML View class for the JSchedule Component
 *
 * @since  0.0.2
 */ // Componentname-View-Viewname
class JScheduleViewJSchedule extends JViewLegacy
{
    public $data;
    public $title;

    /**
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        // Assign data to the view
        $this->title = "Some Titel";
        $state = $this->get('State');
        $items = $this->get('Items');
        $this->sortDirection = $state->get('list.direction');
        $this->sortColumn = $state->get('list.ordering');

        $model = $this->getModel();
        $hint = $model->getHint();
        $schedule = $model->getSchedule();
        MustacheFactory::enableCssClasses($schedule);
        $this->data = array('hint' => $hint, 'schedule' => $schedule);

        // adding frameworks
        JHtml::_('jquery.framework');

        // Adding CSS files
        $document = JFactory::getDocument();
        $options = array("version" => "auto");
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/jschedule.css", $options);
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/custom.css", $options);

        // Adding JS files
        $document->AddScript(JURI::root() . "components/com_jschedule/js/scripts.js", $options);
        $document->AddScript(JURI::root() . "components/com_jschedule/js/mustache/mustache.min.js", $options);
        $template = MustacheFactory::gethintTemplate();
        $document->AddScriptDeclaration("const hint_tpl = `{$template}`;");
        $template = MustacheFactory::getScheduleTemplate();
        $document->AddScriptDeclaration("const schedule_tpl = `{$template}`;");

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JLog::add(implode('<br />', $errors), JLog::WARNING, __CLASS__);

            return false;
        }
        // Display the view
        parent::display($tpl);        
    }
}
