<?php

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
class JScheduleControllerUpload extends JControllerLegacy
{
    protected $default_view = 'schedules';

    public function process()
    {
        //Enable error reporting.
        error_reporting(E_ALL);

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

        // Clean up filename to get rid of strange characters like spaces etc.
        $filename = JFile::makeSafe($file['name']);
        // Set up the source and destination of the file
        $src = $file['tmp_name'];
        //TODO src does not exists
        $dest = JPATH_COMPONENT . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . $filename;
        if (DIRECTORY_SEPARATOR == '\\') {
            $dest = str_replace('/', DIRECTORY_SEPARATOR, $dest);
        }

        // First verify that the file has the right extension. We need zip only.
        if (strtolower(JFile::getExt($filename)) != 'zip') {
            echo JText::_('INVALID FILETYPE');
            //TODO redirect
            die();
        }
        $files = null;
        if (JFile::upload($src, $dest)) {
            $files = $this->unzip($dest, $dest.'_');
        // Redirect to a page of your choice.
        } else {
            // Redirect and throw an error message.
            echo "error in upload!";
            //$this->setRedirect(JRoute::_('index.php?option=com_name&view=confirmation&filename='.$name.'&filesize='.$size.'&tmp='.$fileTemp.'&dir=', false));
        }
        if (!$files) {
            //TODO redirect
            die();
        }

        $res = $this->import($files);

        $view = $this->getView( 'upload', 'html' );

        // assigns the right model to the view
        $model = $this->getModel( 'upload' );
        $view->setModel( $model, true );
        $view->setLayout($res?'default':'error');
        $view->display();
    }

    private function unzip($file, $target)
    {
        // target sollte temp dir sein
        $za = new JArchiveZip();
        if (!$za->extract($file, $target)) {
            echo JText::_("ARCHIVE_IS_CORRUPT");
            return false;
        }
        $filer = "txt";
        return JFolder::files($target, $filter = 'txt', true, true, []);
    }

    private function import($files)
    {
        foreach ($files as $key => $value) {
            echo $value."<br>";
        }
        return true;
    }
}
