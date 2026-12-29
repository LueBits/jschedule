<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Dailyhints;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Model\DailyhintsModel;

final class HtmlView extends BaseHtmlView
{
    /**
     * An array of items
     *
     * @var  array
     */
    protected $items = [];

    /**
     * The pagination object
     *
     * @var  \Joomla\CMS\Pagination\Pagination
     */
    protected $pagination;

    /**
     * The model state
     *
     * @var  \Joomla\Registry\Registry
     */
    protected $state;

    /**
     * Form object for search filters
     *
     * @var  \Joomla\CMS\Form\Form
     */
    public $filterForm;

    /**
     * The active search filters
     *
     * @var  array
     */
    public $activeFilters = [];

    protected int $total = 0;

    protected string $listOrder = '';

    protected string $listDirn = '';

    public function display($tpl = null): void
    {
        /** @var DailyhintsModel $model */
        $model = $this->getModel();

        $this->items = array_map(
            fn($item) => (object) [
                'id' => $item->id,
                'date' => $item->date,
                'content' => strip_tags($item->content),
                'published' => $item->published,
                'updated_by' => $item->updated_by,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ],
            $model->getItems()
        );
        $this->pagination = $model->getPagination();
        $this->state = $model->getState();

        // Set up the search tools / filter form
        $this->filterForm = $model->getFilterForm();
        $this->activeFilters = $model->getActiveFilters();
        $this->total = $model->getTotal();

        // Set ordering properties for the template
        $this->listOrder = $model->getState('list.ordering', 'date');
        $this->listDirn = $model->getState('list.direction', 'ASC');

        if ($this->listDirn !== 'ASC') {
            $this->listDirn = 'DESC';
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_DAILYHINTS_TITLE'), 'bullhorn');

        ToolbarHelper::addNew('dailyhint.add');
        ToolbarHelper::editList('dailyhint.edit');
        ToolbarHelper::deleteList('', 'dailyhints.delete');
    }
}
