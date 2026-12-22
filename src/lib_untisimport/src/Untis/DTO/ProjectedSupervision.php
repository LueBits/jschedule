<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\DTO;

use DateTimeImmutable;
use LueBits\UntisImport\Untis\Enum\SubstitutionType;

final readonly class ProjectedSupervision
{
    public function __construct(
        public DateTimeImmutable $date,
        public SubstitutionType $type,
        public ResolvedSupervision $supervision,
    ) {}
}
