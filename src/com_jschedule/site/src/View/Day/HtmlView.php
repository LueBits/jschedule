<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\View\Day;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\WebAsset\WebAssetManager;
use Lenne\Component\JSchedule\Site\Model\DayModel;

final class HtmlView extends BaseHtmlView
{
    public object $overview;

    public string $selectedDate;

    public function display($tpl = null): void
    {
        /** @var DayModel $model */
        $model = $this->getModel();

        $this->selectedDate = $model->getSelectedDate();

        $this->overview = $model->getOverview(
            $this->selectedDate
        );

        $this->registerAssets();

        parent::display($tpl);
    }

    private function registerAssets(): void
    {
        /** @var WebAssetManager $wa */
        $wa = $this->getDocument()->getWebAssetManager();

        $wa
            ->useStyle('com_jschedule.site')
            ->useScript('com_jschedule.site');
    }
}