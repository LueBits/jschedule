<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\ValueObject\WeekPattern;
use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class Lesson
{
  public function __construct(
    public string $teacherShortName,
    public WeekDay $weekday,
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

  public function isSubstitution(): bool
  {
    return $this->untisLessonId === 0;
  }
}
