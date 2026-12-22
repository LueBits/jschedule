<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Enum;

enum SupervisionChangeType: int
{
    case None = 0;
    case Cancelled = 1;
    case TeacherChanged = 2;
    case Added = 4;
}
