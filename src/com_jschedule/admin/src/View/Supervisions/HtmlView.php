<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Supervisions;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;
use LueBits\Component\JSchedule\Administrator\Model\SupervisionsModel;

class HtmlView extends BaseHtmlView
{
    /** @var object[] */
    protected array $items = [];

    protected ?Pagination $pagination = null;

    protected ?Registry $state = null;

    public ?Form $filterForm = null;

    /** @var array<string, mixed> */
    public array $activeFilters = [];

    protected int $total = 0;

    protected string $listOrder = '';

    protected string $listDirn = '';
    
    public function display($tpl = null)
    {
        /** @var SupervisionsModel $model */
        $model = $this->getModel();
        $this->items = $model->getItems();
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
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_SUPERVISIONS_TITLE'), 'eye');

        ToolbarHelper::addNew('supervision.add');
        ToolbarHelper::editList('supervision.edit');
        ToolbarHelper::deleteList('', 'supervisions.delete');
    }
}
