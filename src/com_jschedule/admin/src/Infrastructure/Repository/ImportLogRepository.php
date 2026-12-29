<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Repository;

use Joomla\Database\DatabaseInterface;
use LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts\ImportLogRepositoryInterface;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\ImportLog;

defined('_JEXEC') or die;

final class ImportLogRepository implements ImportLogRepositoryInterface
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function save(ImportLog $importLog): int
    {
        $data = $importLog->toArray();

        if ($importLog->id !== null) {
            $sets = [];

            foreach ($data as $column => $value) {
                if ($column === 'id') {
                    continue;
                }
                
                $quotedName = $this->db->quoteName($column);
                $quotedValue = $value !== null ? $this->db->quote($value) : 'NULL';
                $sets[] = $quotedName . ' = ' . $quotedValue;
            }

            $query = $this->db->createQuery()
                ->update($this->db->quoteName('#__jschedule_import_log'))
                ->set($sets)
                ->where($this->db->quoteName('id') . ' = ' . (int) $importLog->id);

            $this->db->setQuery($query)->execute();

            return $importLog->id;
        }

        $columns = [];
        $values = [];

        foreach ($data as $column => $value) {
            if ($column === 'id') {
                continue;
            }

            $columns[] = $this->db->quoteName($column);
            $values[] = $value !== null ? $this->db->quote($value) : 'NULL';
        }

        $query = $this->db->createQuery()
            ->insert($this->db->quoteName('#__jschedule_import_log'))
            ->columns($columns)
            ->values(implode(', ', $values));

        $this->db->setQuery($query)->execute();

        return $this->db->insertid();
    }
}
