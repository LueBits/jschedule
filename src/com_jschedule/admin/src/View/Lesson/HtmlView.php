<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Lesson;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Model\LessonModel;

class HtmlView extends BaseHtmlView
{
    protected $form;
    protected $item;

    public function display($tpl = null)
    {
        /** @var LessonModel $model */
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
                ? Text::_('COM_JSCHEDULE_LESSON_ADD')
                : Text::_('COM_JSCHEDULE_LESSON_EDIT'),
            'user'
        );

        ToolbarHelper::apply('lesson.apply');
        ToolbarHelper::save('lesson.save');
        ToolbarHelper::cancel('lesson.cancel', 'JTOOLBAR_CLOSE');
    }
}
