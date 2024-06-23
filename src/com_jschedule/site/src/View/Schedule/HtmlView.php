<?php

namespace Lenne\Component\JSchedule\Site\View\Schedule;

defined('_JEXEC') or die;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Log\Log;
//use Joomla\CMS\Date\Date;
use Joomla\CMS\Uri\Uri;
use Lenne\Component\JSchedule\Site\Helper\TemplateFactory;
use Lenne\Component\JSchedule\Site\Model\ScheduleModel;

/**
 * @package     Joomla.Site
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2020 John Smith. All rights reserved.
 * @license     GNU General Public License version 3; see LICENSE
 */

/**
 * View for the user identity validation form
 */
class HtmlView extends BaseHtmlView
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
        /** @var SiteApplication $app */
        $app = Factory::getApplication();
        $verified = $app->getUserState('login.verified', 'false');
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
        // TODO remove this line
        $this->selectedDate = '2024-02-24';
        $this->selectedDate = $this->getSelectedDate()->format('Y-m-d');
        $state->set('list.date', $this->selectedDate);

        $hint = $this->get('Hint');
        $items = $this->get('Items');
        $supervisions = $this->get('Supervisions');
        $lastChangeSchedule = $this->formatDateTime($this->get('LastScheduleChangeDate'));
        $lastChangeSupervision = $this->formatDateTime($this->get('LastSupervisionChangeDate'));

        TemplateFactory::enableCssClasses($items);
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
        $document = $this->getDocument();
        $options = array("version" => "auto");
        $document->addStyleSheet(Uri::root() . "components/com_jschedule/css/jschedule.css", $options);
        $document->addStyleSheet(Uri::root() . "components/com_jschedule/css/custom.css", $options);

        // Adding JS files
        $document->AddScript(Uri::root() . "components/com_jschedule/js/scripts.js", $options);
        $document->AddScript(Uri::root() . "components/com_jschedule/js/mustache/mustache.min.js", $options);
        $template = TemplateFactory::getHintTemplate();
        $document->AddScriptDeclaration("const hint_tpl = `{$template}`;");
        $template = TemplateFactory::getScheduleTemplate();
        $document->AddScriptDeclaration("const schedule_tpl = `{$template}`;");
        $template = TemplateFactory::getSupervisionTemplate();
        $document->AddScriptDeclaration("const supervision_tpl = `{$template}`;");
        $template = TemplateFactory::getSumTemplate('schedule_sum');
        $document->AddScriptDeclaration("const schedule_sum_tpl = `{$template}`;");
        $template = TemplateFactory::getSumTemplate('supervision_sum');
        $document->AddScriptDeclaration("const supervision_sum_tpl = `{$template}`;");

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            Log::add(implode('<br />', $errors), Log::WARNING, __CLASS__);

            return false;
        }

        $this->params = &$params;
        $this->state = &$state;
        $this->data  = &$data;
        // Display the view
        parent::display($tpl);
    }

    private function formatDateTime(string $dateStr): string
    {
        if (is_null($dateStr) || $dateStr === '') {
            return '';
        }
        $date = date_create($dateStr);
        return date_format($date, 'd.m.Y H:i:s');   //TODO use Date
    }

    private function getSelectedDate(): \DateTime
    {
        /** @var ScheduleModel $model */
        $model = $this->getModel();
        /** @var SiteApplication $app */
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
        $date->sub(new \DateInterval('P1D'));
        return $model->getNextScheduleDate($date);
    }

    private function configureAthentification()
    {
        /** @var SiteApplication $app */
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
