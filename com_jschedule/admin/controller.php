<?php

/**
 * @package Joomla.Administrator
 * @subpackage com_jschedule
 *
 * @copyright Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/**
 * General Controller of HelloWorld component
 *
 * @package Joomla.Administrator
 * @subpackage com_jschedule
 * @since 0.0.7
 */
class JScheduleController extends JControllerLegacy
{
    /**
     * The default view for the display method.
     *
     * @var string
     * @since 12.2
     */
    protected $default_view = 'schedules';

    public function upload()
    {
        //Enable error reporting.
        error_reporting(E_ALL);
        // ini_set("display_errors", 1);
        // if ($requestType != 'POST') {
        //     echo 'Request type was ' . $requestType . ' - File uploads will only work with POST. Are you using method="post" in your form element?<br>';
        //     exit;
        // }

        $app = JFactory::getApplication();
        $input = $app->input;
        // Retrieve file details from uploaded file, sent from upload form
        $file = $input->files->get('file_upload', null, 'RAW');
        $fileError=$file['error'];

        if ($fileError>0) {
            switch (true) {
                    case $fileError==1:
                    echo JText::_('FILE TO LARGE THAN PHP INI ALLOWS');
                    return;

                    case $fileError==2:
                    echo JText::_('FILE TO LARGE THAN HTML FORM ALLOWS');
                    return;

                    case $fileError==3:
                    echo JText::_('ERROR PARTIAL UPLOAD');
                    return;

                    case $fileError==4:
                    echo JText::_('ERROR NO FILE');
                    return;
                }
        }
        jimport('joomla.filesystem.file');
        // Clean up filename to get rid of strange characters like spaces etc.
        $filename = JFile::makeSafe($file['name']);
        // Set up the source and destination of the file
        $src = $file['tmp_name'];
        //TODO src does not exists
        $dest = JPATH_COMPONENT . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . $filename;
        if (DIRECTORY_SEPARATOR == '\\') {
          $dest = str_replace('/', DIRECTORY_SEPARATOR, $dest);
        }
        echo $src.'<br>';
        echo $dest.'<br>';

        //echo file_exists($src).'<br>';
        // echo ini_get('upload_tmp_dir').'<br>';
        echo copy($src, 'c:\xampp\tmp\target.zip').'<br>';

        var_dump($_FILES);
        // $tempFolder = ini_get('upload_tmp_dir');
        // if (!is_dir($tempFolder)) {
        //     echo 'The temp upload directory specified in upload_tmp_dir does not exist: ' . $tempFolder . '<br>';
        //     exit;
        // } else {
        //     echo $tempFolder . ' is a valid directory<br>';
        // }
        // if (!is_writable($tempFolder)) {
        //     echo 'The temp upload directory specified in upload_tmp_dir is not writeable: ' . $tempFolder . '<br>';
        //     echo 'Does PHP have permission to write to this directory?<br>';
        //     exit;
        // } else {
        //     echo $tempFolder . ' is writeable<br>';
        // }
        // if (ini_get('file_uploads') == 1) {
        //     echo 'The file_uploads directive in php.ini is set to 1, which means that your PHP configuration allows file uploads<br>';
        // } else {
        //     echo 'The file_uploads directive in php.ini has been set to 0 - Uploads are disabled on this PHP configuration.<br>';
        //     exit;
        // }
        // First verify that the file has the right extension. We need zip only.
        if (strtolower(JFile::getExt($filename)) == 'zip') {
            echo "zip-ok";
            echo file_exists($src).'<br>';
            if (JFile::upload($src, $dest, false, true)) {
            //if (copy($src, $dest)) {
                // TODO: Add security checks.
                if (!$this->check($dest)) {
                    die();
                }
                $this->unzip($dest, $dest.'_');
            // Redirect to a page of your choice.
            } else {
                // Redirect and throw an error message.
                echo "error in upload!";
                //$this->setRedirect(JRoute::_('index.php?option=com_name&view=confirmation&filename='.$name.'&filesize='.$size.'&tmp='.$fileTemp.'&dir=', false));
            }
        } else {
            // Redirect and notify user file does not have right extension.
            echo JText::_('INVALID FILETYPE');
        }
        die();
    }

    private function check($file)
    {
        echo "security looks good!";
        return true;
    }

    private function unzip($file, $target)
    {
        $za = new ZipArchive();
        $za->open($file);
        print_r($za);
        var_dump($za);
        echo "numFiles: " . $za->numFiles . "\n";
        echo "status: " . $za->status  . "\n";
        echo "statusSys: " . $za->statusSys . "\n";
        echo "filename: " . $za->filename . "\n";
        echo "comment: " . $za->comment . "\n";

        for ($i=0; $i<$za->numFiles;$i++) {
            echo "index: $i\n";
            print_r($za->statIndex($i));
        }
        echo "numFile:" . $za->numFiles . "\n";
    }
}
