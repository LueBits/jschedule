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

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Log\Log;
//use Joomla\CMS\Date\Date;
use Joomla\CMS\Uri\Uri;

require_once('MustacheFactory.php');

/**
 * HTML View class for the JSchedule Component
 *
 * @since  0.0.2
 */ // Componentname-View-Viewname
class JScheduleViewJSchedule extends HtmlView
{
    protected $data;
    protected $params;
    protected $validUser;

    /**
     * The item model state
     *
     * @var    \Joomla\Registry\Registry
     * @since  1.6
     */
    protected $state;
    /**
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    public function display($tpl = null)
    {
        $this->configureAthentification();

        $app = Factory::getApplication();
        $verified = $app->getUserState( 'login.verified', 'false' );
        if ($verified == 'false') {
            // Display the view
            parent::display($tpl);
            return;
        }       

        // Assign data to the view
        $state = $this->get('State');
        $params = $app->getParams();

        $this->sortDirection = $state->get('list.direction');
        $this->sortColumn   = $state->get('list.ordering');
        //$this->selectedDate = '2022-01-17';
        $this->selectedDate = $this->getSelectedDate()->format('Y-m-d');
        $state->set('list.date', $this->selectedDate);
                
        $hint = $this->get('Hint');
        $items = $this->get('Items');
        $supervisions = $this->get('Supervisions');
        $lastChangeSchedule = $this->formatDateTime($this->get('LastScheduleChangeDate'));
        $lastChangeSupervision = $this->formatDateTime($this->get('LastSupervisionChangeDate'));

        MustacheFactory::enableCssClasses($items);
        $data = array(
            'hint' => $hint, 
            'schedule' => $items, 
            'supervision' => $supervisions, 
            'schedule_sum' => $lastChangeSchedule,
            'supervision_sum' => $lastChangeSupervision,
            'schedule_enabled' => !is_null($items) && !empty($items),
            'supervision_enabled' => !is_null($supervisions) && !empty($supervisions)
        );

        // adding frameworks
        HTMLHelper::_('jquery.framework');

        // Adding CSS files
        $document = Factory::getDocument();
        $options = array("version" => "auto");
        $document->addStyleSheet(Uri::root() . "components/com_jschedule/css/jschedule.css", $options);
        $document->addStyleSheet(Uri::root() . "components/com_jschedule/css/custom.css", $options);

        // Adding JS files
        $document->AddScript(Uri::root() . "components/com_jschedule/js/scripts.js", $options);
        $document->AddScript(Uri::root() . "components/com_jschedule/js/mustache/mustache.min.js", $options);
        $template = MustacheFactory::getHintTemplate();
        $document->AddScriptDeclaration("const hint_tpl = `{$template}`;");
        $template = MustacheFactory::getScheduleTemplate();
        $document->AddScriptDeclaration("const schedule_tpl = `{$template}`;");
        $template = MustacheFactory::getSupervisionTemplate();
        $document->AddScriptDeclaration("const supervision_tpl = `{$template}`;");
        $template = MustacheFactory::getSumTemplate('schedule_sum');
        $document->AddScriptDeclaration("const schedule_sum_tpl = `{$template}`;");
        $template = MustacheFactory::getSumTemplate('supervision_sum');
        $document->AddScriptDeclaration("const supervision_sum_tpl = `{$template}`;");

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            Log::add(implode('<br />', $errors), Log::WARNING, __CLASS__);

            return false;
        }

        $this->params= &$params;
        $this->state = &$state;
        $this->data  = &$data;
        // Display the view
        parent::display($tpl);
    }

    private function formatDateTime(string $dateStr): string {
        if (is_null($dateStr) || $dateStr === '') {
            return '';
        }
        $date = date_create($dateStr);        
        return date_format($date, 'd.m.Y H:i:s');   //TODO use Date
    }

    private function getSelectedDate(): \DateTime
    {
        $model = $this->getModel();
        $app = Factory::getApplication();
        $params = $app->getParams();
        $str = $params->get('switch_time');
        if (strtotime($str) === false) {
            return $model->getNextScheduleDate(date_create());
        }
        $date = \DateTime::createFromFormat('H:i', $str);
        $now = date_create();
        if ($now >= $date) {
            return $model->getNextScheduleDate($date);
        }
        // go one day back to find the right interval
        $date->sub(new DateInterval('P1D'));
        return $model->getNextScheduleDate($date);
    }

    private function configureAthentification() {
        $app = Factory::getApplication();
        $params = $app->getParams();

        $auth_user = $params->get('schedule_user');
        $auth_pass = $params->get('schedule_password');        
        $this->validUser = array($auth_user => $auth_pass);

        if (strlen($auth_pass) == 0) {
            $app->setUserState('login.verified', 'true');
        }
    }
}
