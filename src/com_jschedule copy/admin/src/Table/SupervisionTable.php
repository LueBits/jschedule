<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Table;

// No direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

/**
 * Supervision Table class
 *
 * @since  0.0.1
 */
class SupervisionTable extends Table
{
    /**
     * TaskTable constructor override, needed to pass the DB table name and primary key to {@see Table::__construct()}.
     *
     * @param  DatabaseDriver  $db  A database connector object.
     *
     * @since  4.1.0
     */
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__js_supervisions', 'id', $db);
    }
}
