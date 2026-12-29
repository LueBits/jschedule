<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;
use LueBits\Component\JSchedule\Administrator\Domain\Entity\RecordStatus;

final class LessonTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__jschedule_lessons', 'id', $db);
    }

    /**
     * Validation before storing
     */
    public function check(): bool
    {
        $isNew = empty($this->id);

        // Pflichtfeld: date
        if (empty($this->date)) {
            throw new \RuntimeException(Text::_('COM_JSCHEDULE_ERROR_DATE_REQUIRED'));
        }

        // Validierung Datum
        if (!$this->validateDate($this->date)) {
            throw new \RuntimeException(Text::_('COM_JSCHEDULE_ERROR_INVALID_DATE'));
        }

        // period validieren
        if ((int) $this->period < 1) {
            throw new \RuntimeException(Text::_('COM_JSCHEDULE_ERROR_INVALID_PERIOD'));
        }

        // published normalisieren
        $this->published = (int) $this->published === 1 ? 1 : 0;

        // import/manual safety
        if ($isNew) {
            $this->record_status = RecordStatus::MANUAL->value;
        } else {
            $this->record_status = RecordStatus::EDITED->value;
        }

        if (empty($this->coupling)) {
            $this->coupling = 0;
        }

        return true;
    }

    /**
     * Override store to ensure timestamps / consistency
     */
    public function store($updateNulls = false): bool
    {
        $user = Factory::getApplication()->getIdentity();
        $this->updated_by = (string) $user->username;
        $this->updated_at = Factory::getDate()->toSql();
        return parent::store($updateNulls);
    }

    /**
     * Validate Y-m-d date format
     */
    private function validateDate(string $date): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
