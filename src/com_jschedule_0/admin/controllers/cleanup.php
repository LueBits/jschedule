<?php
    use Joomla\CMS\MVC\Controller\BaseController;
    use Joomla\CMS\Factory;
    use Joomla\CMS\Language\Text;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');
jimport('joomla.filesystem.file');

/**
 * HelloWorld Controller
 *
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 * @since       0.0.9
 */
class JScheduleControllerCleanup extends BaseController
{
    protected $default_view = 'schedules';

    public function process()
    {
        //Enable error reporting.
        error_reporting(E_ALL);

        $app = Factory::getApplication();
        $input = $app->input;
        // Retrieve file details from uploaded file, sent from upload form
        $del_date = $input->get('del_date');
        if (empty($del_date)) {
            // Reload or something like that
            echo Text::_('COM_JSCHEDULE_NO_DATE_GIVEN');
            return;
        }

        if (preg_match('/(\d{1,2})\D(\d{1,2})\D(\d{4})/', $del_date, $match)) {
            $del_date = "{$match[3]}-{$match[2]}-{$match[1]}";
        }
        if (!strtotime($del_date)) {
            echo Text::_('COM_JSCHEDULE_DATE_NOT_READABLE');
            return;
        }

        $model = $this->getModel('admin');

        $model->deleteSchedulesBefore($del_date);
        $model->deleteHintsBefore($del_date);
        $model->deleteSupervisionsBefore($del_date);

        $view = $this->getView('cleanup', 'html');
        $view->setModel($model, true);
        //$view->setLayout($result ? 'default' : 'error');
        $view->display();
    }
}
