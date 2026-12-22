<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\ProjectedLesson;
use Lenne\UntisImport\Untis\Enum\WeekState;

final readonly class RegularLessonIndexBuilder
{
    /**
     * @param ProjectedLesson[] $lessons
     */
    public function build(
        array $lessons
    ): RegularLessonIndex {
        $indexed = [];

        foreach ($lessons as $lesson) {
            // filter events
            if (!$lesson->isRegularLesson()) {
                continue;
            }

            if (!$lesson->isActive()) {
                continue;
            }

            $indexed[
                $lesson->lesson->identity->toHash()
            ] = $lesson;
        }

        return new RegularLessonIndex($indexed);
    }
}
