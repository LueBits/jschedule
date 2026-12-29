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

use LueBits\Component\JSchedule\Site\Model\DayModel;
use LueBits\Component\JSchedule\Site\DTO\DayOverview;

use Joomla\CMS\MVC\View\HtmlView as BaseView;

final class RawView extends BaseView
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
