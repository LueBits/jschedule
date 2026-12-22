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

use LueBits\Component\JSchedule\Administrator\Domain\Entity\SchoolClass;
use LueBits\UntisImport\Untis\DTO\SchoolClass as Dto;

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
