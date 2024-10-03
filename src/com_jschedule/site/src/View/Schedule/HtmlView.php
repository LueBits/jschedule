<?php

namespace Lenne\Component\JSchedule\Site\View\Schedule;

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\MVC\View\HtmlView as BaseView;
use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Lenne\Component\JSchedule\Site\Helper\AuthHelper;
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
class HtmlView extends BaseView
{
    use AuthHelper;

    protected $data;
    protected $params;
    protected $validUser;
    protected string $sortDirection;
    protected string $sortColumn;
    protected string $selectedDate;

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
        if (!$this->isVerified()) {
            // Display the view
            parent::display($tpl);
            return;
        }
        /** @var \Joomla\CMS\Application\SiteApplication $app */
        $app = Factory::getApplication();
        /** @var \Lenne\Component\JSchedule\Site\Model\ScheduleModel $model */
        $model = $this->getModel();
        // Assign data to the view
        $state = $this->get('State');
        $params = $app->getParams();

        $this->sortDirection = $state->get('list.direction');
        $this->sortColumn   = $state->get('list.ordering');
        $this->selectedDate = $this->getSelectedDate()->format('Y-m-d');
        // TODO remove this line
        $this->selectedDate = '2022-08-22';

        $hint = $model->getHint($this->selectedDate);
        $items = $model->getItems($this->selectedDate, $this->sortColumn, $this->sortDirection);
        $supervisions = $model->getSupervisions($this->selectedDate);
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
}
