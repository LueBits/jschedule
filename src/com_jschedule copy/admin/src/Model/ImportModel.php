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

use Joomla\Archive\Zip;
use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Form\FormFactoryInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\Table\Table;
use Joomla\Component\Jschedule\Administrator\Model\ConfigurationMismatchException;
use Joomla\Component\Jschedule\Administrator\Model\InputInvalidException;
use Joomla\Filesystem\Exception\FilesystemException;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;

/**
 * Import Model
 *
 * @since  0.0.1
 */
class ImportModel extends FormModel
{
    private string $encoding = "CP1252";

    private const TABLE_NAME = '#__js_imports';
    private const MAX_RECORDS_FOR_HISTORY = 50;

    /**
     * The Application object, for convenience
     *
     * @var AdministratorApplication $app
     * @since  4.1.0
     */
    protected $app;


    /**
     * ImportModel constructor. Needed just to set $app
     *
     * @param   array                      $config       An array of configuration options
     * @param   MVCFactoryInterface|null   $factory      The factory
     * @param   FormFactoryInterface|null  $formFactory  The form factory
     *
     * @since  4.1.0
     * @throws \Exception
     */
    public function __construct($config = [], ?MVCFactoryInterface $factory = null, ?FormFactoryInterface $formFactory = null)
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
    public function getTable($name = 'Import', $prefix = 'Table', $options = []): Table
    {
        return parent::getTable($name, $prefix, $options);
    }

    /**
     * Import the uploaded file
     *
     * @return bool True on success, false on failure
     */
    public function import(): bool
    {
        $destination = JPATH_ADMINISTRATOR . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'com_jschedule' . DIRECTORY_SEPARATOR . 'downloads' . DIRECTORY_SEPARATOR;
        if (!$this->download($destination)) {
            return false;
        }

        $target = $this->unzip($destination);
        File::delete($destination);
        if (!$target) {
            return false;
        }
        $target = $this->getTargetDir($target);
        if (!$target) {
            return false;
        }

        try {
            $date = $this->getUntisDate($target);
            $count = $this->importUntisFiles($target);
            $this->addRecord($date, $count);
        } finally {
            $this->cleanup($target);
        }

        return true;
    }

    private function importUntisFiles(string $folder): ?int
    {
        if ($folder == '') {
            throw new GenericDataException(Text::_('COM_JSCHEDULE_MSG_IMPORT_EMPTY_FOLDER'), 400);
        }
        $result = 0;
        $params = ComponentHelper::getParams('com_jschedule');
        $enabled = $params->get('schedule_import_enabled', 0, 'int');
        if ($enabled) {
            // import lessons
            $handler = new LessonHandler($params);
            $result = $handler->import($folder, $this->encoding);
            $this->setState('lessons', $result);
            unset($handler);
        }
        $enabled = $params->get('supervision_import_enabled', 0, 'int');
        if ($enabled) {
            // import supervisions
            $handler = new SupervisionHandler($params);
            $supervisions = $handler->import($folder, $this->encoding);
            $this->setState('supervisions', $supervisions);
            $result += $supervisions;
            unset($handler);
        }

        $this->setState('upload', $result);
        return $result;
    }

    private function download(string &$destination): bool
    {
        $app  = $this->app;
        // Get the uploaded file information.
        $input = $app->getInput();

        // Do not change the filter type 'raw'. We need this to let files containing PHP code to upload. See \JInputFiles::get.
        $jform = $input->files->get('jform', null, 'raw');
        $untisfile = null;
        if (!empty($jform)) {
            $untisfile = $jform['untisfile'];
        }

        // Make sure that file uploads are enabled in php.
        if (!(bool) ini_get('file_uploads')) {
            throw new ConfigurationMismatchException(Text::_('COM_JSCHEDULE_MSG_IMPORT_ERROR'), 400);
        }

        // If there is no uploaded file, we have a problem...
        if (!is_array($untisfile)) {
            throw new GenericDataException(Text::_('COM_JSCHEDULE_MSG_ERROR_NO_FILE'), 400);
        }
        $fileError = $untisfile['error'];
        if ($fileError > 0) {
            switch (true) {
                case $fileError == 1:
                    throw new ConfigurationMismatchException(Text::_('COM_JSCHEDULE_MSG_FILE_TOO_LARGE_THAN_PHP_INI_ALLOWS'), 400);

                case $fileError == 2:
                    throw new ConfigurationMismatchException(Text::_('COM_JSCHEDULE_MSG_FILE_TOO_LARGE_THAN_HTML_FORM_ALLOWS'), 400);

                case $fileError == 3:
                    throw new InputInvalidException(Text::_('COM_JSCHEDULE_MSG_ERROR_PARTIAL_UPLOAD'), 400);

                case $fileError == 4:
                    throw new FilesystemException(Text::_('COM_JSCHEDULE_MSG_ERROR_NO_FILE'), 400);

                default:
                    throw new FilesystemException(Text::_('COM_JSCHEDULE_MSG_ERROR'), 400);
            }
        }

        $file_tmp = $untisfile['tmp_name'];
        $file_name = File::makeSafe($untisfile['name']);
        $destination .= $file_name;
        if (!move_uploaded_file($file_tmp, $destination)) {
            throw new FilesystemException(Text::_('COM_JSCHEDULE_MSG_ERROR_ON_MOVE'), 400);
        }
        return true;
    }

    private function unzip(string $file): string
    {
        $target = $file . '_';
        $za = new Zip();
        if (!$za->extract($file, $target)) {
            throw new InputInvalidException(Text::_('COM_JSCHEDULE_MSG_ARCHIVE_IS_CORRUPT'), 400);
        }
        if (count(Folder::files($target, 'txt', true, true, [])) == 0) {
            throw new InputInvalidException(Text::_('COM_JSCHEDULE_MSG_ARCHIVE_IS_WRONG'), 400);
        }
        return $target;
    }

    private function addRecord(string $date, int $count): void
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $columns = array('date', 'user', 'message');

        $query
            ->insert($db->quoteName(ImportModel::TABLE_NAME))
            ->columns($db->quoteName($columns))
            ->values(':date, :user, :message');

        $user = Factory::getApplication()->getIdentity();
        $message = sprintf(Text::_('COM_JSCHEDULE_IMPORTS_IMPORT_MESSAGE'), $count);

        $query
            ->bind(':date', $date)
            ->bind(':user', $user->username)
            ->bind(':message', $message);

        $db->setQuery($query);
        $db->execute();
    }

    private function cleanup(string $target): void
    {
        // delete folder
        array_map('unlink', glob("$target/*.*"));
        rmdir($target);

        // delete old im import
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select('id')
            ->from($db->quoteName(ImportModel::TABLE_NAME))
            ->order('created_at DESC')
            ->setLimit(self::MAX_RECORDS_FOR_HISTORY);

        $db->setQuery($query);
        $latest_entries = $db->loadColumn();

        $query = $db->getQuery(true);
        $query->delete($db->quoteName(ImportModel::TABLE_NAME))
            ->where('id NOT IN (' . implode(',', $latest_entries) . ')');

        $db->setQuery($query);
        $db->execute();
    }

    private function getTargetDir(string $folder): string
    {
        foreach (new \DirectoryIterator($folder) as $fileInfo) {
            if ($fileInfo->isDot()) {
                continue;
            }
            if ($fileInfo->isLink()) {
                continue;
            }
            if ($fileInfo->isFile() && strcmp($fileInfo->getFilename(), 'lesson.txt') == 0) {
                return  $fileInfo->getPath();
            }
            if ($fileInfo->isDir()) {
                return $this->getTargetDir($fileInfo->getPathname());
            }
        }

        throw new InputInvalidException(Text::_('COM_JSCHEDULE_MSG_ARCHIVE_IS_WRONG'), 400);
    }

    /**
     * Extracts the date from the untis files in the given folder.
     *
     * @param string $folder
     * @return string|null
     */
    private function getUntisDate(string $folder): ?string
    {
        $dateFile = $folder . DIRECTORY_SEPARATOR . 'date.txt';
        if (!file_exists($dateFile)) {
            throw new InputInvalidException(Text::_('COM_JSCHEDULE_MSG_ARCHIVE_IS_WRONG'), 400);
        }
        $lines = file($dateFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (preg_match('/\d{8}/', $line, $matches)) {
                $date = \DateTime::createFromFormat('Ymd', $matches[0]);
                return $date->format('Y-m-d');
            }
        }

        return null;
    }
}
