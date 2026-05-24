<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\View\Day;

defined('_JEXEC') or die;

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

        parent::display($tpl);
    }
}
