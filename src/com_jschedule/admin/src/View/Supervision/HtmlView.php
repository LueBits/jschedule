<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Supervision;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Model\SupervisionModel;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;

    public function display($tpl = null)
    {
        /** @var SupervisionModel $model */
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
                ? Text::_('COM_JSCHEDULE_SUPERVISION_ADD')
                : Text::_('COM_JSCHEDULE_SUPERVISION_EDIT'),
            'user'
        );

        ToolbarHelper::apply('supervision.apply');
        ToolbarHelper::save('supervision.save');
        ToolbarHelper::cancel('supervision.cancel', 'JTOOLBAR_CLOSE');
    }
}
