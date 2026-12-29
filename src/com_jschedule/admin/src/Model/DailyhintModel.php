<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;

final class DailyHintModel extends AdminModel
{
    public $typeAlias = 'com_jschedule.dailyhint';

    protected $text_prefix = 'COM_JSCHEDULE_DAILYHINT';

    public function getTable($name = 'Dailyhint', $prefix = 'Administrator', $options = [])
    {
        return parent::getTable($name, $prefix, $options);
    }

    public function getForm($data = [], $loadData = true)
    {
        return $this->loadForm(
            'com_jschedule.dailyhint',
            'dailyhint',
            [
                'control' => 'jform',
                'load_data' => $loadData,
            ]
        );
    }

    protected function loadFormData(): mixed
    {
        return $this->getItem();
    }
}
