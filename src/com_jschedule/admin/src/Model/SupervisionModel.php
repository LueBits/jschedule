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

class SupervisionModel extends AdminModel
{
    public $typeAlias = 'com_jschedule.supervision';
    
    protected $text_prefix = 'COM_JSCHEDULE_SUPERVISION';

    public function getTable($type = 'Supervision', $prefix = 'Table', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            'com_jschedule.supervision',
            'supervision',
            [
                'control' => 'jform',
                'load_data' => $loadData
            ]
        );

        return $form;
    }

    protected function loadFormData()
    {
        $item = $this->getItem();

        return $item ?: [];
    }
}
