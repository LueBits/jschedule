<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\ValueObject\WeekPattern;

final readonly class LessonEntry
{
  public function __construct(
    public string $teacherShort,
    public int $weekday,
    public int $period,
    public string $subjectShort,
    public string $roomShort,
    public int $untisLessonId,
    public string $classShort,
    public WeekPattern $weekPattern,
    public int $couplingId,
  ) {}

  public function isRegularLesson(): bool
  {
    return $this->untisLessonId > 0;
  }
}
