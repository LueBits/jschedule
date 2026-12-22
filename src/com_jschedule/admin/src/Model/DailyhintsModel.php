<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\HTML\Helpers\Select;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\QueryInterface;

final class DailyhintsModel extends ListModel
{
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }

    protected function populateState($ordering = 'a.date', $direction = 'DESC'): void
    {
        parent::populateState($ordering, $direction);
    }

    protected function getListQuery(): QueryInterface
    {
        $db = $this->getDatabase();

        $query = $db->createQuery();

        $query
            ->select([
                'a.id',
                'a.date',
                'LEFT(a.content, 100) AS content',
                'a.published',
                'a.updated_by',
                'a.created_at',
                'a.updated_at'
                ])
            ->from($db->quoteName('#__jschedule_daily_hints', 'a'));

        // Ordering
        $orderCol = $this->state->get('list.ordering', 'a.date');
        $orderDir = $this->state->get('list.direction', 'DESC');
        $query->order($db->escape($orderCol . ' ' . $orderDir));

        return $query;
    }
}
