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

use Joomla\Database\DatabaseInterface;
use LueBits\Component\JSchedule\Site\DTO\DailyHint;
use LueBits\Component\JSchedule\Site\DTO\DayOverview;
use LueBits\Component\JSchedule\Site\DTO\PresentedLesson;
use LueBits\Component\JSchedule\Site\DTO\PresentedSupervision;
use LueBits\Component\JSchedule\Site\DTO\RawLesson;
use LueBits\Component\JSchedule\Site\Service\Formatter\SupervisionPeriodFormatter;

final readonly class DayOverviewService
{
    public function __construct(
        private DatabaseInterface $db,
        private CoupledLessonAggregator $coupledLessonAggregator,
        private LessonPresentationAggregator $lessonAggregator,
        private SupervisionPeriodFormatter $supervisionPeriodFormatter,
    ) {}

    public function getOverview(string $date): DayOverview
    {
        return new DayOverview(
            date: $date,
            dailyHints: $this->fetchDailyHints($date),
            lessons: $this->fetchLessons($date),
            supervisions: $this->fetchSupervisions($date),
            lastUpdates: $this->fetchLastUpdates($date),
        );
    }

    /**
     * @return DailyHint[]
     */
    private function fetchDailyHints(string $date): array
    {
        $db = $this->db;
        $query = $db->createQuery()
            ->select([
                'id',
                'date',
                'content',
            ])
            ->from($db->quoteName('#__jschedule_daily_hints'))
            ->where('date = :date')
            ->where('published = 1')
            ->bind(':date', $date);

        $rows = (array) $this->db
            ->setQuery($query)
            ->loadAssocList();

        return array_map(
            static fn(array $row): DailyHint => new DailyHint(
                id: (int) $row['id'],
                date: $row['date'],
                content: $row['content'],
            ),
            $rows
        );
    }

    /**
     * @return PresentedLesson[]
     */
    private function fetchLessons(string $date): array
    {
        $db = $this->db;
        $query = $db->createQuery()
            ->select([
                'l.id',
                'l.date',
                'l.period',
                'l.important',
                'l.lesson_number',
                'l.coupling',

                'c.long_name AS class_name',

                's.long_name AS subject_name',
                'ss.long_name AS sub_subject_name',

                "TRIM(CONCAT(t.first_name, ' ', t.last_name)) AS teacher_name",
                "TRIM(CONCAT(st.first_name, ' ', st.last_name)) sub_teacher_name",

                'r.long_name AS room_name',
                'sr.long_name AS sub_room_name',

                'l.hint',
                'l.record_status',
            ])
            ->from($db->quoteName('#__jschedule_lessons', 'l'))

            ->leftJoin($db->quoteName('#__jschedule_classes', 'c') . ' ON c.id = l.class_id')

            ->leftJoin($db->quoteName('#__jschedule_subjects', 's') . ' ON s.id = l.subject_id')
            ->leftJoin($db->quoteName('#__jschedule_subjects', 'ss') . ' ON ss.id = l.sub_subject_id')

            ->leftJoin($db->quoteName('#__jschedule_teachers', 't') . ' ON t.id = l.teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_teachers', 'st') . ' ON st.id = l.sub_teacher_id')

            ->leftJoin($db->quoteName('#__jschedule_rooms', 'r') . ' ON r.id = l.room_id')
            ->leftJoin($db->quoteName('#__jschedule_rooms', 'sr') . ' ON sr.id = l.sub_room_id')

            ->where('l.date = :date')
            ->where('l.published = 1')
            ->order('l.period ASC')
            ->bind(':date', $date);

        $rows = (array) $this->db
            ->setQuery($query)
            ->loadAssocList();

        $rawLessons = array_map(
            static fn(array $row): RawLesson => new RawLesson(
                id: (int) $row['id'],
                date: $row['date'],
                period: (int) $row['period'],

                important: (bool) $row['important'],

                lessonNumber: empty($row['lesson_number']) ? null : (int) $row['lesson_number'],
                coupling: (int) $row['coupling'],

                class: $row['class_name'],
                subject: $row['subject_name'],
                subSubject: $row['sub_subject_name'],

                teacher: $row['teacher_name'],
                subTeacher: $row['sub_teacher_name'],

                room: $row['room_name'],
                subRoom: $row['sub_room_name'],

                hint: $row['hint'],
                recordStatus: $row['record_status'],
            ),
            $rows
        );

        $coupledLessons = $this->coupledLessonAggregator->aggregate($rawLessons);
        return $this->lessonAggregator
            ->aggregate($coupledLessons);
    }

    /**
     * @return PresentedSupervision[]
     */
    private function fetchSupervisions(string $date): array
    {
        $db = $this->db;
        $query = $db->createQuery()
            ->select([
                's.id',
                's.date',
                's.period',

                "TRIM(CONCAT(t.first_name, ' ', t.last_name)) AS teacher_name",
                "TRIM(CONCAT(st.first_name, ' ', st.last_name)) sub_teacher_name",

                'c.long_name AS corridor_name',
            ])
            ->from($db->quoteName('#__jschedule_supervisions', 's'))

            ->leftJoin($db->quoteName('#__jschedule_teachers', 't') . ' ON t.id = s.teacher_id')
            ->leftJoin($db->quoteName('#__jschedule_teachers', 'st') . ' ON st.id = s.sub_teacher_id')

            ->leftJoin($db->quoteName('#__jschedule_corridors', 'c') . ' ON c.id = s.corridor_id')

            ->where('s.date = :date')
            ->where('s.published = 1')
            ->order('s.period ASC')
            ->bind(':date', $date);

        $rows = (array) $this->db
            ->setQuery($query)
            ->loadAssocList();

        return array_map(
            fn(array $row): PresentedSupervision => new PresentedSupervision(
                id: (int) $row['id'],
                date: $row['date'],

                period: (int) $row['period'],
                periodLabel: $this->supervisionPeriodFormatter->format((int) $row['period']),

                teacher: $row['teacher_name'],
                subTeacher: $row['sub_teacher_name'],
                corridor: $row['corridor_name'],
            ),
            $rows
        );
    }

    /**
     * @return string[]
     */
    private function fetchLastUpdates(string $date): array
    {
        $db = $this->db;

        // 1. Die Subqueries vorbereiten – mit dem Platzhalter :targetDate
        $querySupervision = $db->createQuery()
            ->select('MAX(djs.updated_at)')
            ->from($db->quoteName('#__jschedule_supervisions', 'djs'))
            ->where($db->quoteName('djs.date') . ' = :targetDate'); // <-- Named Placeholder

        $queryLesson = $db->createQuery()
            ->select('MAX(dl.updated_at)')
            ->from($db->quoteName('#__jschedule_lessons', 'dl'))
            ->where($db->quoteName('dl.date') . ' = :targetDate'); // <-- Gleicher Platzhalter

        // 2. Die Hauptabfrage zusammenbauen
        $query = $db->createQuery()
            ->select('(' . $querySupervision . ') AS supervision_update')
            ->select('(' . $queryLesson . ') AS lesson_update');

        // 3. Den Wert an den Platzhalter binden
        // Parameter: (Platzhalter, Variable/Wert, Datentyp)
        $query->bind(':targetDate', $date);

        // 4. Ausführen
        $db->setQuery($query);
        return $db->loadAssoc();
    }
}
