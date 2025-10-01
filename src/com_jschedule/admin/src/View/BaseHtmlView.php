<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 */

namespace Lenne\Component\JSchedule\Administrator\View;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Language\Text;

/**
 * Base View class for com_jschedule
 */
abstract class BaseHtmlView extends HtmlView
{
    /**
     * Helper to build a standardized title with optional count
     *
     * @param   string   $langKey     Language key for the title
     * @param   object   $pagination  Pagination object (optional)
     *
     * @return  string
     */
    protected function buildTitle(string $langKey, $pagination = null): string
    {
        $title = Text::_($langKey);

        if ($pagination && isset($pagination->total) && $pagination->total) {
            $title .= " <span class='count' aria-hidden='true'>(" . (int) $pagination->total . ")</span>";
        }

        return $title;
    }
}
