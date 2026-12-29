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

use DateTimeImmutable;
use LueBits\Component\JSchedule\Administrator\Domain\Import\Supervision;
use LueBits\UntisImport\Untis\DTO\ProjectedSupervision;

final readonly class SupervisionImportMapper
{
    public function map(
        ProjectedSupervision $dto,
    ): Supervision {
        return new Supervision(
            identity: $dto->supervision->identity->toHash(),

            date: $dto->date,

            period: $dto->supervision->timeSlot->periodNumber,

            teacherShortName: $dto->supervision->teacher?->shortName,
            substituteTeacherShortName: $dto->supervision->substituteTeacher?->shortName,

            corridorShortName: $dto->supervision->corridor?->shortName,
        );
    }

    /**
     * @param ProjectedSupervision[] $dtos
     * @return Supervision[]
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
