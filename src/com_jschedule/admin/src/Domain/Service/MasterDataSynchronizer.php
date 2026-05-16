<?php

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
        // corridors
        $corridors = self::extractCorridors($lessonSubstitutions, $supervisions);
        // rooms
        $rooms = self::extractRooms($lessonSubstitutions, $supervisions);
        // classes
        $classes = self::extractClasses($lessonSubstitutions, $supervisions);
        // subjects
        $subjects = self::extractSubjects($lessonSubstitutions, $supervisions);
        $this->subjectRepo->upsert($subjects);
        // teachers
        $teachers = self::extractTeachers($lessonSubstitutions, $supervisions);
        $this->teacherRepo->upsert($teachers);
    }

        /**
     * @param ResolvedSubstitution[] $lessonSubstitutions
     * @param ProjectedSupervision[] $supervisions
     * @return Room[]
     */
    private static function extractRooms(
        array $lessonSubstitutions
    ): array {
        $rooms = [];

        foreach ($lessonSubstitutions as $substitution) {
            if ($room = $substitution->room) { {
                    $rooms[$room->shortName] = RoomMapper::fromDto($room);
                }
                if ($room = $substitution->substituteRoom) {
                    $rooms[$room->shortName] = RoomMapper::fromDto($room);
                }
            }
        }

        return array_values($rooms);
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
            if ($teacher = $substitution->teacher) { {
                    $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
                }
                if ($teacher = $substitution->substituteTeacher) {
                    $teachers[$teacher->shortName] = TeacherMapper::fromDto($teacher);
                }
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
