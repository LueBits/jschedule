<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use DateInterval;
use DateTimeImmutable;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Input\Input;

final readonly class PresentationDateResolver
{
    public function __construct(
        private readonly DatabaseInterface $db
    ) {}

    public function resolve(?Input $input = null): string
    {
        $input ??= Factory::getApplication()->getInput();

        /**
         * Frontend-Override hat immer Vorrang
         */
        $selectedDate = $input->getString('date');

        if (($selectedDate ?? '') !== '') {
            return $selectedDate;
        }

        $params = ComponentHelper::getParams('com_jschedule');

        $switchTime = (string) $params->get(
            'frontend_day_switch_time',
            '17:00'
        );

        $now = new DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $switchDateTime = new DateTimeImmutable($today . ' ' . $switchTime);

        $result = $now;
        if ($now > $switchDateTime) {
            $result = $now->add(new DateInterval('P1D'));
        }

        return $this->getNextScheduleDate($result)->format('Y-m-d');
    }

    private function getNextScheduleDate(DateTimeImmutable $dt): DateTimeImmutable
    {
        $db = $this->db;

        $date = $dt->format('Y-m-d');

        $buildQuery = function (string $table) use ($db, $date) {
            $q = $db->createQuery()
                ->select($db->quoteName(['date']))
                ->from($db->quoteName($table))
                ->where($db->quoteName('date') . ' >= ' . $db->quote($date))
                ->order($db->quoteName('date'))
                ->setLimit(1);

            return $q;
        };

        $schedule = $buildQuery('#__jschedule_lessons');
        $hint     = $buildQuery('#__jschedule_daily_hints');
        $sv       = $buildQuery('#__jschedule_supervisions');

        $query = $schedule
            ->unionAll($hint)
            ->unionAll($sv)
            ->order($db->quoteName('date'))
            ->setLimit(1);

        $db->setQuery($query);
        $row = $db->loadRow();

        if ($row === null) {
            return $this->getNextWorkDay($dt);
        }

        return new DateTimeImmutable($row[0]);
    }

    private function getNextWorkDay(\DateTimeImmutable $dt): \DateTimeImmutable
    {
        $result = $dt;
        do {
            $result = $result->modify('+1 day'); // gibt neue Instanz zurück
        } while ($this->isWeekend($result) || $this->isPublicHoliday($result));
        return $result;
    }

    private function isWeekend(\DateTimeImmutable $dt): bool
    {
        return (int)$dt->format('N') > 5;
    }

    private function isPublicHoliday(\DateTimeImmutable $dt): bool
    {
        $fixedHolidays = ['01.01', '01.05', '03.10', '31.10', '25.12', '26.12'];

        if (in_array($dt->format('d.m'), $fixedHolidays, true)) {
            return true;
        }

        $year   = (int)$dt->format('Y');
        $easter = (new \DateTimeImmutable())->setTimestamp(easter_date($year))
            ->setTime(0, 0, 0);

        $diff   = $easter->diff($dt);
        $offset = $diff->invert ? -$diff->days : $diff->days;

        return match ($offset) {
            -2  => true,  // Karfreitag
            1  => true,  // Ostermontag
            39  => true,  // Christi Himmelfahrt
            50  => true,  // Pfingstmontag
            default => false,
        };
    }
}
