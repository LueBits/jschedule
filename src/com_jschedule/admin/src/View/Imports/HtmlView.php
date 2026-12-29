<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\View\Imports;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use LueBits\Component\JSchedule\Administrator\Application\Policy\ImportPolicy;
use LueBits\Component\JSchedule\Administrator\Model\ImportsModel;
use LueBits\Component\JSchedule\Administrator\Application\Policy\PolicyFactory;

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

    protected ImportPolicy $policy;

    public function display($tpl = null): void
    {
        $layout = $this->getLayout();
        /** @var ImportsModel $model */
        $model = $this->getModel();

        if ($layout === 'import') {
            $factory = new  PolicyFactory();
            $this->policy = $factory->createImportPolicy();

            $this->addImportToolbar();
        } else {
            $this->items = $model->getItems();
            $this->pagination = $model->getPagination();
            $this->state = $model->getState();

            // Set up the search tools / filter form
            $this->filterForm = $model->getFilterForm();
            $this->activeFilters = $model->getActiveFilters();
            $this->total = $model->getTotal();

            // Set ordering properties for the template
            $this->listOrder = $model->getState('list.ordering', 'lastname');
            $this->listDirn = $model->getState('list.direction', 'ASC');

            if ($this->listDirn !== 'ASC') {
                $this->listDirn = 'DESC';
            }

            $this->addDefaultToolbar();
        }

        parent::display($tpl);
    }

    private function addDefaultToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_IMPORTS_TITLE'), 'upload');

        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=imports&layout=import'),
            Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'),
            'upload'
        );

        ToolbarHelper::preferences('com_jschedule');
    }

    private function addImportToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'), 'upload');

        ToolbarHelper::custom(task: 'imports.upload', icon: 'upload', alt: Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'), listSelect: false);
        ToolbarHelper::cancel('imports.cancel', 'JCANCEL');
    }
}
