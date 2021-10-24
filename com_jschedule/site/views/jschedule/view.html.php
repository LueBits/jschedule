<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_HelloWorld
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * HTML View class for the HelloWorld Component
 *
 * @since  0.0.2
 */ // Componentname-View-Viewname
class JScheduleViewJSchedule extends JViewLegacy
{
    /**
     * Display the Hello World view
     *
     * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  void
     */
    function display($tpl = null)
    {
        JLog::add('display..', JLog::DEBUG, __CLASS__);
        // Assign data to the view
        $this->title = $this->get('Msg');
        
        $this->schedule = $this->get('Schedule');

        // adding frameworks
        //JHtml::_('bootstrap.framework');
        JHtml::_('jquery.framework');

        // Adding CSS files
        $document = JFactory::getDocument();
        $options = array("version" => "auto");
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/jschedule.css", $options);
        $document->addStyleSheet(JURI::root() . "components/com_jschedule/css/custom.css", $options);
        //$document->addStyleSheet(JURI::root() . "components/com_jschedule/css/bootstrap-datepicker.min.css", $options);
        //$document->addStyleSheet("https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css");

        // Adding JS files
        $document->AddScript(JURI::root() . "components/com_jschedule/js/scripts.js", $options);
        //$document->AddScript(JURI::root() . "components/com_jschedule/js/bootstrap-datepicker.js", $options);
        //$document->AddScript("https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js");
	/*
	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<!-- Popper JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<!-- Bootstrap JS -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<!-- Bootstrap Datepicker JS -->
	<script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
	<!-- Page Script -->
	<script src="assets/js/scripts.js"></script>
*/    
        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            JLog::add(implode('<br />', $errors), JLog::WARNING, __CLASS__);

            return false;
        }
        // Display the view
        parent::display($tpl);
        JLog::add('display..done', JLog::DEBUG, __CLASS__);
    }
}
