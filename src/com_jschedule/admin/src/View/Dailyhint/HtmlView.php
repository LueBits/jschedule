<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Dailyhint;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Model\DailyHintModel;

final class HtmlView extends BaseHtmlView
{
    protected mixed $form;
    protected mixed $item;

    public function display($tpl = null): void
    {
        /** @var DailyhintModel $model */
        $model = $this->getModel();

        $this->form = $model->getForm();
        $this->item = $model->getItem();

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        $isNew = empty($this->item->id);

        ToolbarHelper::title(
            $isNew
                ? Text::_('COM_JSCHEDULE_DAILYHINT_ADD')
                : Text::_('COM_JSCHEDULE_DAILYHINT_EDIT'),
            'sticky-note'
        );

        ToolbarHelper::apply('dailyhint.apply');
        ToolbarHelper::save('dailyhint.save');
        ToolbarHelper::cancel('dailyhint.cancel', 'JTOOLBAR_CLOSE');
    }
}
