<?php

namespace {{Namespace}}\{{Side}}\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\AdminModel;

/**
 * {{Name}} item model (singular) - backs the edit/add form view.
 * Extends AdminModel, not ListModel.
 */
class {{Name}}Model extends AdminModel
{
    public $typeAlias = '{{namespace_lower}}.{{name_lower}}';

    public function getTable($type = '{{Name}}', $prefix = 'Table', $config = [])
    {
        return parent::getTable($type, $prefix, $config);
    }

    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            '{{namespace_lower}}.{{name_lower}}',
            '{{name_lower}}',
            ['control' => 'jform', 'load_data' => $loadData]
        );

        return $form ?: false;
    }

    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState(
            '{{namespace_lower}}.edit.{{name_lower}}.data',
            []
        );

        if (empty($data)) {
            $data = $this->getItem();
        }

        return $data;
    }
}
