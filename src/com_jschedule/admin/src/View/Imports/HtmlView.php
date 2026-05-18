<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\View\Imports;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Lenne\Component\JSchedule\Administrator\Model\ImportsModel;

final class HtmlView extends BaseHtmlView
{
    public array $items = [];

    public function display($tpl = null): void
    {
        $layout = $this->getLayout();
        /** @var ImportsModel $model */
        $model = $this->getModel();

        if ($layout === 'import') {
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

            // // Populate filter options dynamically (list fields in the filter form)
            // if ($this->filterForm) {
            //     $classField = $this->filterForm->getField('class');
            //     if ($classField) {
            //         foreach ($model->getFilterOptions('class') as $option) {
            //             $classField->addOption($option, ['value' => $option]);
            //         }
            //     }

            //     $yearField = $this->filterForm->getField('year_level_id');
            //     if ($yearField) {
            //         foreach ($model->getFilterOptions('year_level_id') as $value => $text) {
            //             $yearField->addOption($text, ['value' => $value]);
            //         }
            //     }
            // }

            $this->addDefaultToolbar();
        }

        parent::display($tpl);
    }

    private function addDefaultToolbar(): void
    {
        ToolbarHelper::title(
            Text::_('COM_JSCHEDULE_IMPORTS_TITLE')
        );

        ToolbarHelper::link(
            Route::_('index.php?option=com_jschedule&view=imports&layout=import'),
            Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'),
            'upload'
        );
    }

    private function addImportToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'), 'upload');

        ToolbarHelper::custom('imports.upload', 'upload', '', Text::_('COM_JSCHEDULE_IMPORT_UPLOAD'), false);
        ToolbarHelper::cancel('imports.cancel', 'JCANCEL');
    }
}
