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

use LueBits\UntisImport\Untis\ValueObject\LessonChanges;

final readonly class DetectedLessonChanges
{
    public function __construct(
        public ?ProjectedLesson $lesson,
        public LessonChanges $changes,
        public ProjectedLesson $referenceLesson,
    ) {}
}
