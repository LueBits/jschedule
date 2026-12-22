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

use LueBits\Component\JSchedule\Administrator\Domain\Entity\Subject;
use LueBits\UntisImport\Untis\DTO\Subject as Dto;

final class SubjectMapper
{
    public static function fromDto(Dto $dto): Subject
    {
        return new Subject(
            id: null,
            shortName: $dto->shortName,
            longName: $dto->longName,
        );
    }
}
