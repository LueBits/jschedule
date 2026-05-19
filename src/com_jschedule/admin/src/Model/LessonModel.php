<?php

namespace Lenne\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;

class LessonModel extends AdminModel
{
    protected $context = 'com_jschedule.lesson';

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
