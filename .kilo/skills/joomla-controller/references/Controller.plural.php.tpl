<?php

namespace {{Namespace}}\{{Side}}\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\AdminController;

/**
 * {{Names}} list controller (plural) - handles batch actions, publish,
 * unpublish, delete, etc. for the list view. Extends AdminController,
 * not FormController.
 */
class {{Names}}Controller extends AdminController
{
    protected $text_prefix = '{{NAMESPACE_UPPER}}_{{NAMES_UPPER}}';

    public function getModel($name = '{{Name}}', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
