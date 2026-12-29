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

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\ParameterType;

final class ImportsModel extends ListModel
{
    protected $context = 'com_jschedule.imports';

    protected $filterFormName = 'filter_imports';

    public function __construct($config = [])
    {
        $config['filter_fields'] = array(
            'id',
            'import_hash',
            'started_at',
            'ended_at',
            'source_file',
            'entries_count',
            'created_by'
        );

        parent::__construct($config);
    }

    protected function populateState($ordering = 'started_at', $direction = 'DESC'): void 
    {
        parent::populateState($ordering, $direction);
    }

    protected function getListQuery()
    {
        $db = $this->getDatabase();

        $query = $db->createQuery();

        $query
            ->select([
                $db->quoteName('id'),
                $db->quoteName('import_hash'),
                $db->quoteName('started_at'),
                $db->quoteName('ended_at'),
                $db->quoteName('source_file'),
                $db->quoteName('status'),
                $db->quoteName('entries_count'),
                $db->quoteName('created_by'),
            ])
            ->from(
                $db->quoteName('#__jschedule_import_log')
            );

        $search = trim(
            (string) $this->getState('filter.search')
        );

        if ($search !== '') {

            $search = '%' . $search . '%';

            $query->where(
                $db->quoteName('source_file') . ' LIKE :search'
            );

            $query->bind(
                ':search',
                $search,
                ParameterType::STRING
            );
        }

        $status = $this->getState('filter.status');

        if (!empty($status)) {

            $query->where(
                $db->quoteName('status') . ' = :status'
            );

            $query->bind(
                ':status',
                $status,
                ParameterType::STRING
            );
        }

        $ordering = $this->state->get(
            'list.ordering',
            'started_at'
        );

        $direction = $this->state->get(
            'list.direction',
            'DESC'
        );

        $query->order(
            $db->escape($ordering)
                . ' '
                . $db->escape($direction)
        );

        return $query;
    }

    /**
     * Fügt berechnete Felder hinzu.
     */
    public function getItems(): array
    {
        $items = parent::getItems();

        foreach ($items as $item) {

            if (
                $item->ended_at !== null
                && $item->started_at !== null
            ) {

                $start = strtotime($item->started_at);
                $end = strtotime($item->ended_at);

                $item->duration = max(
                    0,
                    $end - $start
                ) . 's';
            } else {

                $item->duration = '-';
            }
        }

        return $items;
    }
}
