<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Application\Import\Mapper;

defined('_JEXEC') or die;

use Lenne\Component\JSchedule\Administrator\Domain\Entity\SchoolClass;
use Lenne\UntisImport\Untis\DTO\SchoolClass as Dto;

final class SchoolClassMapper
{
    public static function fromDto(Dto $dto): SchoolClass
    {
        return new SchoolClass(
            id: null,
            shortName: $dto->shortName,
            longName: $dto->longName,
        );
    }
}
