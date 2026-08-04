<?php

namespace {{Namespace}}\{{Side}}\View\{{Name}};

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

/**
 * {{Name}} edit view (singular). Lives in a folder named after the
 * singular view name; pairs with {{Name}}Model.
 */
class HtmlView extends BaseHtmlView
{
    /** @var \Joomla\CMS\Form\Form */
    protected $form;

    /** @var mixed */
    protected $item;

    /** @var \Joomla\CMS\Object\CMSObject */
    protected $state;

    public function display($tpl = null)
    {
        $this->form  = $this->get('Form');
        $this->item  = $this->get('Item');
        $this->state = $this->get('State');

        $this->addToolbar();

        return parent::display($tpl);
    }

    protected function addToolbar()
    {
        $isNew = ($this->item->id == 0);
        ToolbarHelper::title($isNew ? 'New {{Name}}' : 'Edit {{Name}}');
        ToolbarHelper::apply('{{name_lower}}.apply');
        ToolbarHelper::save('{{name_lower}}.save');
        ToolbarHelper::cancel('{{name_lower}}.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
    }
}
