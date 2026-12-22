<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */


namespace LueBits\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;

class LessonModel extends AdminModel
{
    public $typeAlias = 'com_jschedule.lesson';

    protected $text_prefix = 'COM_JSCHEDULE_LESSON';

    public function getTable($type = 'Lesson', $prefix = 'Table', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            'com_jschedule.lesson',
            'lesson',
            [
                'control' => 'jform',
                'load_data' => $loadData
            ]
        );

        return $form;
    }

    protected function loadFormData()
    {
        return $this->getItem();
    }
}
