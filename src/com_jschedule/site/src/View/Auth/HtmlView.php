<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\View\Auth;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

final class HtmlView extends BaseHtmlView
{
    public bool $hasError = false;

    public function display($tpl = null): void
    {
        $input = Factory::getApplication()->input;

        $this->hasError = (bool) $input->getInt('error', 0);

        parent::display($tpl);
    }
}