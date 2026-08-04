<?php

namespace {{Namespace}}\{{Side}}\View\{{Names}};

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

/**
 * {{Names}} list view (plural). Lives in a folder named after the
 * plural view name; pairs with {{Names}}Model.
 */
class HtmlView extends BaseHtmlView
{
    /** @var array */
    protected $items;

    /** @var \Joomla\CMS\Object\CMSObject */
    protected $state;

    /** @var \Joomla\CMS\Pagination\Pagination */
    protected $pagination;

    /** @var \Joomla\CMS\Form\Form */
    protected $filterForm;

    /** @var array */
    protected $activeFilters;

    public function display($tpl = null)
    {
        $this->items          = $this->get('Items');
        $this->state           = $this->get('State');
        $this->pagination       = $this->get('Pagination');
        $this->filterForm       = $this->get('FilterForm');
        $this->activeFilters    = $this->get('ActiveFilters');

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        ToolbarHelper::title('{{Names}}');
        ToolbarHelper::addNew('{{name_lower}}.add');
        ToolbarHelper::editList('{{name_lower}}.edit');
        ToolbarHelper::deleteList('', '{{names_lower}}.delete');
    }
}
