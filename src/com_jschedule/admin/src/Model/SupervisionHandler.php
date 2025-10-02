<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_JSchedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Model;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\Database\Exception\ExecutionFailureException;
use Joomla\Registry\Registry;
use Lenne\Component\JSchedule\Administrator\Helper\DatabaseTrait;

class SupervisionHandler
{
    use DatabaseTrait;

    private const SUPERVISION_TABLE_NAME = '#__js_supervisions';
    private array $hourMaps;

    public function __construct(Registry $params)
    {
        $params ??= new Registry();
        $this->hourMaps = $this->createMapping($params);
    }

    private function createMapping(Registry $params)
    {
        $key_pattern = "supervision_hour_";
        $result = array();
        for ($i = 1; $i < 11; $i++) {
            $key = "$key_pattern{$i}";
            $result[$i] = $params->get($key, "", 'string');
        }
        return $result;
    }

    public function import(string $folder, string $encoding): int
    {
        // importing the supervisions
        $reader = \Lenne\Untis\Import\Factory::getSupervisionReader($folder, $encoding);
        $visions = $reader->readSupervisions();
        return $this->saveSupervisions($visions);
    }

    private function insertSupervision(\Lenne\Untis\Import\Schedule\Supervision &$item, string $hKey): bool
    {
        $table = self::SUPERVISION_TABLE_NAME;
        // Get a db connection.
        $db = $this->getDbo();
        $dbo = $this->mapSupervisionToDbObject($item, $hKey);
        try {
            return $db->insertObject($table, $dbo);
        } catch (ExecutionFailureException $e) {
            throw new GenericDataException(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 400, $e);
        } finally {
            $dbo = null;
            unset($db);
        }
    }

    private function updateSupervision(\Lenne\Untis\Import\Schedule\Supervision &$item, int $id, string $hKey): bool
    {
        $table = self::SUPERVISION_TABLE_NAME;
        $dbo = $this->mapSupervisionToDbObject($item, $hKey);
        $dbo->id = $id;
        // changed for the very date!
        $now = new \DateTime();
        $changed = date_format($now, "Y-m-d H:i:s");
        $dbo->changed_at = $changed;
        $db = $this->getDbo();
        try {
            return $db->updateObject($table, $dbo, 'id', false);
        } catch (ExecutionFailureException $e) {
            throw new GenericDataException(Text::sprintf('COM_JSCHEDULE_UPLOAD_WRITE_ERROR_', $e->getMessage()), 400, $e);
        } finally {
            $dbo = null;
            unset($db);
        }
    }

    private function mapSupervisionToDbObject(\Lenne\Untis\Import\Schedule\Supervision &$vision, ?string $hKey = null)
    {
        $result = new \stdClass();
        if (isset($hKey)) {
            $result->h_key = $hKey;
        }
        if (isset($hourLabel)) {
            $result->hour_label = $hourLabel;
        }
        $result->date = $vision->date->format('Y-m-d');
        $result->hour = $vision->hour;
        if (array_key_exists($vision->hour, $this->hourMaps)) {
            $result->hour_label = $this->hourMaps[$vision->hour];
        } else {
            $result->hour_label = $vision->hour;
        }
        $result->teacher_token      = $vision->teacher->token;
        $result->teacher_forename   = $vision->teacher->firstName;
        $result->teacher_surname    = $vision->teacher->lastName;
        $result->sub_teacher_token  = $vision->subTeacher->token;
        $result->sub_teacher_forename = $vision->subTeacher->firstName;
        $result->sub_teacher_surname = $vision->subTeacher->lastName;
        $result->corridor_token      = $vision->corridor->token;
        $result->corridor_long       = $vision->corridor->name;
        $result->mode                = $vision->mode->value;    // TODO: can be null?
        $result->published           = true;

        unset($vision);
        return $result;
    }

    private function getSupervisionHKeys(array &$visions)
    {
        foreach ($visions as &$vision) {
            yield $this->hashSupervision($vision);
        }
        unset($vision);
        unset($visions);
    }

    private function getSupervisionHKeysRows(array &$items): array
    {
        if (empty($items)) {
            return array();
        }

        $table = self::SUPERVISION_TABLE_NAME;
        $h_keys = '';
        foreach ($this->getSupervisionHKeys($items) as $key) {
            $h_keys .= "'" . $key . "',";
        }
        $h_keys = rtrim($h_keys, ',');

        // Get a db connection.
        $db = $this->getDbo();;
        $query = $db->getQuery(true);
        $query->select(array('id', 'h_key', 'date', 'sub_teacher_token'))
            ->from($db->quoteName($table))
            ->where($db->quoteName('h_key') . " IN (" . $h_keys . ')');

        $db->setQuery($query);
        $result = $db->loadAssocList('h_key');

        $query->clear();
        $query = null;
        $h_keys = null;
        unset($db);
        return $result;
    }

    private function saveSupervisions(array &$items): int
    {
        $result = 0;
        $hKeys = $this->getSupervisionHKeysRows($items);
        foreach ($items as &$item) {
            try {
                $res = false;
                $hKey = $this->hashSupervision($item);
                if (array_key_exists($hKey, $hKeys)) {
                    $res = $this->updateSupervision($item, $hKeys[$hKey]['id'], $hKey);
                } else {
                    $res = $this->insertSupervision($item, $hKey);
                }
                if ($res) {
                    $result++;
                } else {
                    //TODO ERROR HANDLING
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                var_dump($item);
            }
        }
        $hKeys = null;

        return $result;
    }

    private function hashSupervision(\Lenne\Untis\Import\Schedule\Supervision &$item): string
    {
        $date = $item->date->format('Y-m-d');
        $hour = $item->hour;
        $teacher = $item->teacher->token;
        return hash('md5', "$date-$hour-$teacher");
    }
}
