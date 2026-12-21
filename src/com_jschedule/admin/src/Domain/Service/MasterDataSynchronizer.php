<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;
use Lenne\UntisImport\Untis\DTO\ProjectedSupervision;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\CorridorMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\RoomMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\SchoolClassMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\SubjectMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\TeacherMapper;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\Corridor;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\Room;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\SchoolClass;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\Subject;
use Lenne\Component\JSchedule\Administrator\Domain\Entity\Teacher;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;

final class MasterDataSynchronizer
{
    public function __construct(
        private TeacherRepositoryInterface $teacherRepo,
        private RoomRepositoryInterface $roomRepo,
        private SubjectRepositoryInterface $subjectRepo,
        private SchoolClassRepositoryInterface $classRepo,
        private CorridorRepositoryInterface $corridorRepo,
    ) {}

    /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @param ProjectedSupervision[] $supervisions
     */
    public function sync(
        array $lessonSubstitutions,
        array $supervisions,
    ): void {
        $corridors = self::extractCorridors($supervisions);
        $rooms = self::extractRooms($lessonSubstitutions);
        $classes = self::extractClasses($lessonSubstitutions);
        $subjects = self::extractSubjects($lessonSubstitutions);
        $teachers = self::extractTeachers($lessonSubstitutions, $supervisions);

        $this->corridorRepo->upsert($corridors);
        $this->roomRepo->upsert($rooms);
        $this->classRepo->upsert($classes);
        $this->subjectRepo->upsert($subjects);
        $this->teacherRepo->upsert($teachers);
    }

    /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @return Room[]
     */
    private static function extractRooms(
        array $lessonSubstitutions,
    ): array {
        $rooms = [];

        foreach ($lessonSubstitutions as $substitution) {
            if ($room = $substitution->room) {
                $rooms[$room->shortName] = RoomMapper::fromDto($room);
            }

            if ($room = $substitution->substituteRoom) {
                $rooms[$room->shortName] = RoomMapper::fromDto($room);
            }
        }

        return array_values($rooms);
    }

    /**
     * @param ProjectedSupervision[] $supervisions
     * @return Corridor[]
     */
    private static function extractCorridors(
        array $supervisions,
    ): array {
        $corridors = [];

        foreach ($supervisions as $supervision) {
            if ($corridor = $supervision->supervision->corridor) {
                $corridors[$corridor->shortName] = CorridorMapper::fromDto($corridor);
            }
        }

        return array_values($corridors);
    }

    /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @return SchoolClass[]
     */
    private static function extractClasses(
        array $lessonSubstitutions,
    ): array {
        $classes = [];

        foreach ($lessonSubstitutions as $substitution) {
            if ($class = $substitution->class) {
                $classes[$class->shortName] = SchoolClassMapper::fromDto($class);
            }
        }

        return array_values($classes);
    }

    /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @return Subject[]
     */
    private static function extractSubjects(
        array $lessonSubstitutions,
    ): array {
        $subjects = [];

        foreach ($lessonSubstitutions as $substitution) {
            if ($subject = $substitution->subject) {
                $subjects[$subject->shortName] = SubjectMapper::fromDto($subject);
            }

            if ($subject = $substitution->substituteSubject) {
                $subjects[$subject->shortName] = SubjectMapper::fromDto($subject);
            }
        }

        return array_values($subjects);
    }

    /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @param ProjectedSupervision[] $supervisions
     * @return Teacher[]
     */
    private static function extractTeachers(
        array $lessonSubstitutions,
        array $supervisions,
    ): array {
        $teachers = [];

        foreach ($lessonSubstitutions as $substitution) {
            if ($teacher = $substitution->teacher) {
                $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
            }

            if ($teacher = $substitution->substituteTeacher) {
                $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
            }
        }

        foreach ($supervisions as $supervision) {
            if ($teacher = $supervision->supervision->teacher) {
                $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
            }

            if ($teacher = $supervision->supervision?->substituteTeacher) {
                $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
            }
        }

        return array_values($teachers);
    }
}
