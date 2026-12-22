<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Application\Import\Mapper;

defined('_JEXEC') or die;

use LueBits\Component\JSchedule\Administrator\Domain\Import\LessonSubstitution;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;

final readonly class LessonImportMapper
{
    public function map(
        ResolvedSubstitution $dto,
    ): LessonSubstitution {
        return new LessonSubstitution(
            identity: $dto->identity->toHash(),

            date: $dto->date,
            period: $dto->timeSlot->periodNumber,
            coupling: $dto->identity->couplingId,
            lessonNumber: $dto->identity->untisLessonId,

            classShortName: $dto->class?->shortName,

            teacherShortName: $dto->teacher?->shortName,
            substituteTeacherShortName: $dto->substituteTeacher?->shortName,

            subjectShortName: $dto->subject?->shortName,
            substituteSubjectShortName: $dto->substituteSubject?->shortName,

            roomShortName: $dto->room?->shortName,
            substituteRoomShortName: $dto->substituteRoom?->shortName,
        );
    }

    /**
     * @param ResolvedSubstitution[] $dtos
     * @return LessonSubstitution[]
     */
    public function mapMany(array $dtos): array
    {
        $items = [];

        foreach ($dtos as $dto) {
            $items[] = $this->map($dto);
        }

        return $items;
    }
}
