<?php

namespace {{Namespace}}\{{Side}}\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

/**
 * {{Name}} table class - one row per {{name_lower}}.
 *
 * Always singular: a Table class represents a single database row and is
 * shared by both the singular (item) and plural (list) stacks of the
 * same entity. Do not generate a plural Table class.
 */
class {{Name}}Table extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('{{table_name}}', 'id', $db);
    }

    public function check()
    {
        // Add field-level validation here, e.g.:
        // if (trim($this->title) === '') {
        //     $this->setError(\Joomla\CMS\Language\Text::_('COM_{{NAMESPACE_UPPER}}_ERROR_TITLE_REQUIRED'));
        //     return false;
        // }

        return parent::check();
    }
}
