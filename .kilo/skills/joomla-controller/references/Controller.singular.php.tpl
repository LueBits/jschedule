<?php

namespace {{Namespace}}\{{Side}}\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\FormController;

/**
 * {{Name}} item controller (singular) - handles save / apply / cancel
 * for a single record. Extends FormController, not AdminController.
 */
class {{Name}}Controller extends FormController
{
    protected $text_prefix = '{{NAMESPACE_UPPER}}_{{NAME_UPPER}}';
}
