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

enum LessonChangeType: int
{
    case None = 0;

    case Cancelled = 1;
    case Added = 2;

    case TeacherChanged = 4;
    case RoomChanged = 8;
    case SubjectChanged = 16;
}
