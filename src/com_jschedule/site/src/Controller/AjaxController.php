<?php

namespace Lenne\Component\JSchedule\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Response\JsonResponse;
use Lenne\Component\JSchedule\Site\Helper\AuthHelper;
use Lenne\Component\JSchedule\Site\Helper\TemplateFactory;
use Lenne\Component\JSchedule\Site\Model\ScheduleModel;

class AjaxController extends BaseController
{
    use AuthHelper;

    protected $validUser;

    public function update()
    {
        /** @var \Joomla\CMS\Application\SiteApplication $app */
        $app = Factory::getApplication();
        $this->configureAthentification();
        if (!$this->isVerified()) {
            // Display the view
            $app->enqueueMessage(Text::_('COM_JSCHEDULE_ERROR_NOT_AUTH'), 'warning');
            echo new JsonResponse($response = null, $message = Text::_('COM_JSCHEDULE_ERROR_NOT_AUTH'), $error = true);
            return;
        }
        try {
            /** @var \Lenne\Component\JSchedule\Site\Model\ScheduleModel $model */
            $model = $this->getModel("schedule");
            // $state = $model->getState();
            $input = $app->input;
            $sortDirection = $input->get('dir', null, 'string');
            $sortColumn    = $input->get('order', null, 'string');
            $selectedDate  = $input->get('date', null, 'string');
            // //$selectedDate = '2022-01-17';
            if (!$selectedDate) {
                $app->enqueueMessage(Text::_('COM_JSCHEDULE_ERROR_NO_DATE'), 'warning');
                echo new JsonResponse($response = null, $message = Text::_('COM_JSCHEDULE_ERROR_NO_DATE'), $error = true);
                return;
            }

            $hint = $model->getHint($selectedDate);
            $items = $model->getItems($selectedDate, $sortColumn, $sortDirection);
            $supervisions = $model->getSupervisions($selectedDate);
            $lastChangeSchedule = $this->formatDateTime($model->getLastScheduleChangeDate());
            $lastChangeSupervision = $this->formatDateTime($model->getLastSupervisionChangeDate());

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

            echo new JsonResponse($data);
        } catch (\Exception $e) {
            echo new JsonResponse($e);
        }
    }

    private function formatDateTime(string $dateStr): string
    {
        if (is_null($dateStr) || $dateStr === '') {
            return '';
        }
        $date = date_create($dateStr);
        return date_format($date, 'd.m.Y H:i:s');
    }
}
