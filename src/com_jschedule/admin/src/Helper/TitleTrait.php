<?php

namespace Lenne\Component\JSchedule\Administrator\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

trait TitleTrait
{
    protected function setDefaultTitle($text = 'COM_JSCHEDULE_TITLE')
    {
        Factory::getApplication()->getDocument()->setTitle(
            Factory::getApplication()->getConfig()->get('sitename') . ' – ' . Text::_($text)
        );
    }
}
