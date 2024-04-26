<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedules
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Model;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\Factory;

/**
 * HintsModel Model
 *
 * @since  0.0.1
 */
class HintsModel extends ListModel
{
    private const TABLE_NAME = '#__js_hints';

    /**
     * Constructor.
     *
     * @param   array  $config  An optional associative array of configuration settings.
     *
     * @see     JController
     * @since   1.6
     */
    public function __construct($config = array())
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = array(
                'id',
                'date',
                'hints',
                'changed_at',
                'created_at',
                'published'
            );
        }

        parent::__construct($config);
    }

    /**
     * Method to auto-populate the model state.
     *
     * This method should only be called once per instantiation and is designed
     * to be called on the first call to the getState() method unless the model
     * configuration flag to ignore the request is set.
     *
     * Note. Calling getState in this method will result in recursion.
     *
     * @param   string  $ordering   An optional ordering field.
     * @param   string  $direction  An optional direction (asc|desc).
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function populateState($ordering = null, $direction = null)
    {
        parent::populateState('date', 'DESC');
    }

    /**
     * Method to build an SQL query to load the list data.
     *
     * @return      string  An SQL query
     */
    protected function getListQuery()
    {
        // Initialize variables.
        $db    = $this->getDatabase();
        $query = $db->getQuery(true);

        // Create the base select statement.
        $query->select('*')
              ->from($db->quoteName(self::TABLE_NAME));

        // Filter by published state
        $published = $this->getState('filter.published');
        if (is_numeric($published)) {
            $query->where('published = ' . (int) $published);
        } elseif ($published === '') {
            $query->where('(published IN (0, 1))');
        }

        // Filter by date
        $date = $this->getState('filter.date');
        if (preg_match('/(\d{1,2})\D(\d{1,2})\D(\d{4})/', $date, $match)) {
            $date = "{$match[3]}-{$match[2]}-{$match[1]}";
        }
        if (strtotime($date)) {
            $query->extendWhere('AND', array('date = ' . $db->quote($date)));
        }

        // Filter: like / search
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $like = $db->quote('%' . $search . '%');
            $query->where('hints LIKE ' . $like);
        }

        // Add the list ordering clause.
        $orderCol    = $this->getState('list.ordering', 'date');
        $orderDirn   = $this->getState('list.direction', 'DESC');

        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }
}
