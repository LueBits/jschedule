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

use LueBits\UntisImport\Untis\ValueObject\WeekPattern;
use LueBits\UntisImport\Untis\Enum\Weekday;

final readonly class Lesson
{
  public function __construct(
    public string $teacherShortName,
    public Weekday $weekday,
    public int $period,
    public string $subjectShortName,
    public string $roomShortName,
    public int $untisLessonId,
    public string $classShortName,
    public WeekPattern $weekPattern,
    public int $couplingId,
  ) {}

  public function isRegularLesson(): bool
  {
    return $this->untisLessonId > 0;
  }
}
