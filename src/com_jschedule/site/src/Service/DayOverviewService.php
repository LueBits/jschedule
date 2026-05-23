<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use Joomla\Database\DatabaseInterface;

final readonly class DayOverviewService
{
    public function __construct(
        private DatabaseInterface $db
    ) {
    }

    /**
     * Zentrale Tagesaggregation (MVP)
     *
     * Später wird das Ergebnis durch DTOs ersetzt:
     * - DayOverview
     * - PresentedLesson
     * - PresentedSupervision
     */
    public function getOverview(string $date): array
    {
        return [
            'date' => $date,
            'dailyHints' => $this->fetchDailyHints($date),
            'lessons' => $this->fetchLessons($date),
            'supervisions' => $this->fetchSupervisions($date),
        ];
    }

    /**
     * Daily Hints
     */
    private function fetchDailyHints(string $date): array
    {
        $query = $this->db->getQuery(true)
            ->select([
                'id',
                'date',
                'content',
                'published',
                'created_at',
                'updated_at',
            ])
            ->from('#__jschedule_daily_hints')
            ->where('date = :date')
            ->where('published = 1')
            ->bind(':date', $date);

        return (array) $this->db
            ->setQuery($query)
            ->loadAssocList();
    }

    /**
     * Lessons (roh, noch ohne Aggregation)
     *
     * Wichtig:
     * - KEINE Blockbildung hier
     * - KEIN auto_merge hier
     * - nur Sortierung + Rohdaten
     */
    private function fetchLessons(string $date): array
    {
        $query = $this->db->getQuery(true)
            ->select([
                'id',
                'date',
                'period',
                'coupling',

                'class_id',
                'teacher_id',
                'sub_teacher_id',
                'room_id',
                'sub_room_id',
                'subject_id',
                'sub_subject_id',

                'record_status',
                'published',
                'hint',

                'created_at',
                'updated_at',
            ])
            ->from('#__jschedule_lessons')
            ->where('date = :date')
            ->where('published = 1')
            ->order('period ASC')
            ->bind(':date', $date);

        return (array) $this->db
            ->setQuery($query)
            ->loadAssocList();
    }

    /**
     * Supervisions (roh)
     */
    private function fetchSupervisions(string $date): array
    {
        $query = $this->db->getQuery(true)
            ->select([
                'id',
                'date',
                'period',
                'teacher_id',
                'sub_teacher_id',
                'corridor_id',
                'published',
                'created_at',
                'updated_at',
            ])
            ->from('#__jschedule_supervisions')
            ->where('date = :date')
            ->where('published = 1')
            ->order('period ASC')
            ->bind(':date', $date);

        return (array) $this->db
            ->setQuery($query)
            ->loadAssocList();
    }
}