<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\View\Day;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use LueBits\Component\JSchedule\Site\Model\DayModel;
use LueBits\Component\JSchedule\Site\DTO\DayOverview;

final class HtmlView extends BaseHtmlView
{
    public string $pageClass = '';

    public int $showHeading = 1;

    public string $pageHeading = '';

    public string $pageTitle = '';

    public DayOverview $overview;

    public string $selectedDate;

    public function display($tpl = null): void
    {
        /** @var DayModel $model */
        $model = $this->getModel();

        $this->selectedDate = $model->getSelectedDate();
        $this->overview = $model->getOverview($this->selectedDate);

        $app    = Factory::getApplication();
        $menu   = $app->getMenu();
        $item   = $menu->getActive();

        if ($item) {
            $menuTitle = $item ? $item->title : '';
            $params = $item->getParams();

            $this->pageTitle   = $menuTitle;
            $this->showHeading = (int) $params->get('show_page_heading', 1);
            $this->pageHeading = $menuTitle;
            $this->pageClass   = $params->get('pageclass_sfx', '');

            $customPageTitle   =  $params->get('page_title', '');
            if ($customPageTitle !== '') {
                $this->pageTitle   = $customPageTitle;
            }
            $customPageHeading =  $params->get('page_heading', '');
            if ($customPageHeading !== '') {
                $this->pageHeading = $customPageHeading;
            }
        }

        // Browsertitel setzen
        if ($this->pageTitle) {
            $this->getDocument()->setTitle($this->pageTitle);
        }

        parent::display($tpl);
    }
}
