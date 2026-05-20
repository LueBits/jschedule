<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\Registry\Registry;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\ImportType;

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
        if ($this->type === null) {
            $this->type = ImportType::MANUAL->value;
        } else {
            $type = ImportType::tryFrom($this->type);
            $this->type = $type === null ? ImportType::MANUAL->value : $type;
        }

        // identity fallback (falls manuell erzeugt)
        if (empty($this->identity)) {
            $this->identity = $this->generateIdentity();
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
        $isNew = empty($this->id);

        if ($isNew) {
            $this->created_at = Factory::getDate()->toSql();
        }

        $this->updated_at = Factory::getDate()->toSql();

        return parent::store($updateNulls);
    }

    /**
     * Generate stable identity for manual entries
     */
    private function generateIdentity(): string
    {
        // TODO: das ist falsch. Die Identity muss sich aus dem DTO ergeben.
        return hash(
            'sha256',
            ($this->date ?? '') . '|' . ($this->period ?? '') . '|' . microtime(true)
        );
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
