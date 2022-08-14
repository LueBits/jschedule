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
    /**
     * Returns the schedule in JSON format.
     */
    function display($tpl = null)
    {
        $app = JFactory::getApplication();
        $input = $app->input;
        $selectedDate = $input->get('date', null, 'string');
        //$selectedDate = '2022-01-17';
        $sortColumn   = $input->get('order', null, 'string');
        $sortDirection= $input->get('dir', null, 'string');
        if (!$selectedDate) {
            $app->enqueueMessage('No date given');
            echo new JResponseJson(null, JText::_('COM_JSCHEDULE_ERROR_NO_DATE'), true);
            return;
        }

        $state = $this->get('State');
        $state->set('list.direction', $sortDirection);
        $state->set('list.ordering',$sortColumn);
        $state->set('list.date', $selectedDate);

        $model = $this->getModel();
<<<<<<< src/com_jschedule/site/views/jschedule/view.json.php
        $items = $model->getItems();
        MustacheFactory::enableCssClasses($items);
        $hint  = $model->getHint($selectedDate);
        $supervisions = $model->getSupervisions($selectedDate);
        $lastChangeSchedule = $this->formatDateTime($this->get('LastScheduleChangeDate'));
        $lastChangeSupervision = $this->formatDateTime($this->get('LastSupervisionChangeDate'));
        $data   = array(
            'hint' => $hint, 
            'schedule' => $items, 
            'supervision' => $supervisions,
            'schedule_sum' => $lastChangeSchedule,
            'supervision_sum' => $lastChangeSupervision,
=======
        $hint  = $model->getHint($selectedDate);
        $supervisions = $model->getSupervisions($selectedDate);
        $lastChange = $this->formatDateTime($this->get('LastChangeDate'));
        $items = $model->getItems();        
        MustacheFactory::enableCssClasses($items);
        $data   = array(
            'hint' => $hint, 
            'schedule' => $items, 
            'supervision' => $supervisions, 
            'sum' => $lastChange,
>>>>>>> src/com_jschedule/site/views/jschedule/view.json.php
            'schedule_enabled' => !is_null($items) && !empty($items),
            'supervision_enabled' => !is_null($supervisions) && !empty($supervisions)
        );
        echo new JResponseJson($data);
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
