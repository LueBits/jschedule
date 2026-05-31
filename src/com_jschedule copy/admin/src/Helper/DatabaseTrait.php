<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Helper;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Joomla\Database\DatabaseInterface;

/**
 * Trait to get the database object
 *
 * @since  4.0.0
 */
trait DatabaseTrait
{
    /**
     * Get the database object
     *
     * @return  DatabaseInterface  The database object
     *
     * @since  4.0.0
     */
    public function getDbo(): DatabaseInterface
    {
        return Factory::getContainer()->get(DatabaseInterface::class);
    }

    /**
     * Insert mit Debug – Ersatz für $db->insertObject()
     *
     * @param DatabaseInterface $db
     * @param string $table Tabellenname
     * @param object $object stdClass oder Entity
     * @param string|null $key Name der PK-Spalte (falls Autoincrement, wird Wert ins Objekt geschrieben)
     * @param bool $useNulls TRUE = Null-Werte auch schreiben, FALSE = überspringen
     * @return bool
     */
    function insertObjectWithDebug(
        DatabaseInterface $db,
        string $table,
        object $object,
        ?string $key = null,
        bool $useNulls = false
    ): bool {
        $columns = [];
        $values  = [];

        foreach (get_object_vars($object) as $k => $v) {
            if ($k === $key && ($v === null || $v === 0)) {
                // Autoincrement → nicht setzen
                continue;
            }

            $columns[] = $db->quoteName($k);

            if ($v === null && !$useNulls) {
                $values[] = 'NULL';
            } else {
                $values[] = $db->quote($v);
            }
        }

        $query = $db->getQuery(true)
            ->insert($db->quoteName($table))
            ->columns($columns)
            ->values(implode(',', $values));

        if (JDEBUG) {
            $sql = (string) $query;
            Log::add($sql, Log::DEBUG, 'com_jschedule');
        }

        $db->setQuery($query)->execute();

        // Falls Autoincrement → ID ins Objekt schreiben
        if ($key && (empty($object->$key) || $object->$key == 0)) {
            $object->$key = $db->insertid();
        }

        return true;
    }

    /**
     * Update mit Debug – Ersatz für $db->updateObject()
     *
     * @param DatabaseInterface $db
     * @param string $table Tabellenname
     * @param object $object stdClass oder Entity
     * @param string $key Primärschlüssel-Spalte
     * @param bool $useNulls TRUE = Null-Werte auch schreiben, FALSE = überspringen
     * @return bool
     */
    function updateObjectWithDebug(
        DatabaseInterface $db,
        string $table,
        object $object,
        string $key,
        bool $useNulls = false
    ): bool {
        $fields   = [];
        $keyValue = null;

        foreach (get_object_vars($object) as $k => $v) {
            if ($k === $key) {
                $keyValue = $v;
                continue;
            }

            if ($v === null && !$useNulls) {
                continue; // skip Nulls
            }

            $fields[] = $db->quoteName($k) . ' = ' . ($v === null ? 'NULL' : $db->quote($v));
        }

        if ($keyValue === null) {
            throw new \InvalidArgumentException("updateObjectWithDebug: Key column '$key' missing in object");
        }

        $query = $db->getQuery(true)
            ->update($db->quoteName($table))
            ->set($fields)
            ->where($db->quoteName($key) . ' = ' . $db->quote($keyValue));

        if (JDEBUG) {
            $sql = (string) $query;
            Log::add($sql, Log::DEBUG, 'com_jschedule');
        }

        // Query ausführen
        $db->setQuery($query)->execute();

        return true;
    }
}
