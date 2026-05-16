<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Repository;

use Joomla\Database\DatabaseInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;
use DateTimeImmutable;

defined('_JEXEC') or die;

final class ScheduleRepository implements ScheduleRepositoryInterface
{
    public function __construct(
        private DatabaseInterface $db
    ) {}

    public function save(array $entries): void
    {
        // batch insert oder merge logic später in 1.3
    }

    public function findByDate(DateTimeImmutable $date): array
    {
        $sqlDate = $date->format('Y-m-d');
        $query = $this->db->getQuery(true)
            ->select('*')
            ->from('#__jschedule_schedule_entries')
            ->where('entry_date = :date')
            ->bind(':date', $sqlDate);

        return $this->db->setQuery($query)->loadObjectList();
    }

    public function existsByHash(string $hash): bool
    {
        $query = $this->db->getQuery(true)
            ->select('1')
            ->from('#__jschedule_schedule_entries')
            ->where('entry_hash = :hash')
            ->bind(':hash', $hash);

        // Wir limitieren das Ergebnis auf 1, da ein Treffer reicht
        $query->setLimit(1);

        $result = $this->db->setQuery($query)->loadResult();

        // Wenn ein Eintrag existiert, gibt loadResult() '1' zurück, andernfalls null
        return $result !== null;
    }
}
