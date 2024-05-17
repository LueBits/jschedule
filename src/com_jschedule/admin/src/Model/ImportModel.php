<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Model;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\Date\Date;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormFactoryInterface;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Object\CMSObject;
use Joomla\CMS\Table\Table;

/**
 * Import Model
 *
 * @since  0.0.1
 */
class ImportModel extends FormModel //AdminModel
{
    /**
     * The Application object, for convenience
     *
     * @var AdministratorApplication $app
     * @since  4.1.0
     */
    protected $app;

    private const TABLE_NAME = '#__js_hints';

    /**
     * HintModel constructor. Needed just to set $app
     *
     * @param   array                      $config       An array of configuration options
     * @param   MVCFactoryInterface|null   $factory      The factory
     * @param   FormFactoryInterface|null  $formFactory  The form factory
     *
     * @since  4.1.0
     * @throws \Exception
     */
    public function __construct($config = [], MVCFactoryInterface $factory = null, FormFactoryInterface $formFactory = null)
    {
        $this->app = Factory::getApplication();

        parent::__construct($config, $factory, $formFactory);
    }

    /**
     * Method to get the record form.
     *
     * @param   array    $data      Data for the form.
     * @param   boolean  $loadData  True if the form is to load its own data (default case), false if not.
     *
     * @return  mixed    A Form object on success, false on failure
     *
     * @since   1.6
     */
    public function getForm($data = array(), $loadData = true)
    {
        // Get the form.
        $form = $this->loadForm(
            'com_jschedule.import',
            'import',
            array(
                'control' => 'jform',
                'load_data' => $loadData
            )
        );

        if (empty($form)) {
            return false;
        }
        // $user = $this->app->getIdentity();

        // // If new entry, set task type from state
        // if ($this->getState('hint.id', 0) === 0 && $this->getState('hint.type') !== null) {
        //     $form->setValue('hint', null, $this->getState('hint.type'));
        // }

        // // @todo : Check if this is working as expected for new items (id == 0)
        // if (!$user->authorise('core.edit.state', 'com_jschedule.hint.' . $this->getState('hint.id'))) {
        //     // Disable fields
        //     $form->setFieldAttribute('state', 'disabled', 'true');

        //     // No "hacking" ._.
        //     $form->setFieldAttribute('state', 'filter', 'unset');
        // }

        return $form;
    }

    /**
     * Don't need to define this method since the parent getTable()
     * implicitly deduces $name and $prefix anyways. This makes the object
     * more transparent though.
     *
     * @param   string  $name     Name of the table
     * @param   string  $prefix   Class prefix
     * @param   array   $options  Model config array
     *
     * @return Table
     *
     * @since  4.1.0
     * @throws \Exception
     */
    public function getTable($name = 'Hint', $prefix = 'Table', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    // /**
    //  * Method to get the data that should be injected in the form.
    //  *
    //  * @return  mixed  The data for the form.
    //  *
    //  * @since   1.6
    //  */
    // protected function loadFormData()
    // {
    //     // Check the session for previously entered form data.
    //     $data = $this->app->getUserState(
    //         'com_schedule.edit.hint.data',
    //         array()
    //     );

    //     if (empty($data)) {
    //         $data = $this->getItem();
    //     }

    //     if ($data->id == 0) {
    //         $data->date = date('Y-m-d');
    //         $data->published = "1";
    //     }

    //     return $data;
    // }

    // /**
    //  * Prepare and sanitise the table prior to saving.
    //  *
    //  * @param   Table  $table  A Table object.
    //  *
    //  * @return  void
    //  *
    //  * @since   1.6
    //  */
    // protected function prepareTable($table)
    // {
    //     // fix UTC-bug
    //     $user = $this->app->getIdentity();
    //     $timezone = $user->getTimezone();
    //     $date = new Date($table->date);
    //     $date->setTimezone($timezone);
    //     $table->date = $date->toSQL(true);
    //     $table->changed_at = null;
    // }

    /**
     * Method to validate the form data.
     *
     * @param   Form   $form   The form to validate against.
     * @param   array   $data   The data to validate.
     * @param   string  $group  The name of the field group to validate.
     *
     * @return  array|boolean  Array of filtered data if valid, false otherwise.
     *
     * @see     FormRule
     * @see     FilterInput
     * @since   3.9.25
     */
    public function validate($form, $data, $group = null)
    {
        // $isNewRecord = $data['id'] == 0;

        // if ($isNewRecord) {
        //     $date = date_create($data['date']);
        //     $formattedDate = $date->format('Y-m-d');

        //     // Use prepared statements to prevent SQL injection
        //     $db = $this->getDatabase();
        //     $query = $db->getQuery(true)
        //         ->select('id')
        //         ->from($db->quoteName(self::TABLE_NAME))
        //         ->where($db->quoteName('date') . ' = ' . $db->quote($formattedDate));

        //     $db->setQuery($query);
        //     $result = $db->loadResult();

        //     if (!is_null($result)) {
        //         $this->setError(Text::_('COM_JSCHEDULE_ERROR_DATE_ALREADY_EXISTS'));
        //         return false;
        //     }
        // }

        return parent::validate($form, $data, $group);
    }


    public function import()
    {
        $app      = Factory::getApplication();
        // Get the uploaded file information.
        $input    = $app->getInput();

        // Do not change the filter type 'raw'. We need this to let files containing PHP code to upload. See \JInputFiles::get.
        $jform = $input->files->get('jform', null, 'raw');
        $untisfile = null;
        if (!empty($jform)) {
            $untisfile = $jform['untisfile'];
        }

        // Make sure that file uploads are enabled in php.
        if (!(bool) ini_get('file_uploads')) {
            $app->enqueueMessage(Text::_('COM_INSTALLER_MSG_INSTALL_WARNINSTALLFILE'), 'error');

            return false;
        }

        // Make sure that zlib is loaded so that the package can be unpacked.
        if (!extension_loaded('zlib')) {
            $app->enqueueMessage(Text::_('COM_INSTALLER_MSG_INSTALL_WARNINSTALLZLIB'), 'error');

            return false;
        }

        // If there is no uploaded file, we have a problem...
        if (!is_array($untisfile)) {
            $app->enqueueMessage(Text::_('COM_INSTALLER_MSG_INSTALL_NO_FILE_SELECTED'), 'error');

            return false;
        }

        $file_tmp = $untisfile['tmp_name'];
        $file_name = $untisfile['name'];
        $destination = JPATH_ADMINISTRATOR . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'com_jschedule' . DIRECTORY_SEPARATOR . 'downloads' . DIRECTORY_SEPARATOR;
        $destination .= $file_name;

        if (move_uploaded_file($file_tmp, $destination)) {
            echo "File uploaded successfully.";
        } else {
            echo "Error uploading file.";
        }

    }

    // /**
    //  * Method to save the form data.
    //  *
    //  * @param   array  $data  The form data.
    //  *
    //  * @return  boolean  True on success, False on error.
    //  *
    //  * @since   1.6
    //  */
    // public function save($data)
    // {
    //     var_dump()
    //     $this->import();
    // }
}
