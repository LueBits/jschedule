<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\View\Day;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Lenne\Component\JSchedule\Site\Model\DayModel;
use Lenne\Component\JSchedule\Site\DTO\DayOverview;

final class HtmlView extends BaseHtmlView
{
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
            $params = $item->getParams();

            $this->pageTitle   = $params->get('page_title',      '');
            $this->showHeading = (int) $params->get('show_page_heading', 1);
            $this->pageHeading = $params->get('page_heading',    '');
            $this->pageClass   = $params->get('pageclass_sfx',   '');
        }

        // Browsertitel setzen
        if ($this->pageTitle) {
            $this->getDocument()->setTitle($this->pageTitle);
        }

        parent::display($tpl);
    }
}
