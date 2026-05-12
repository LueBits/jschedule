<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\Enum\SubstitutionType;
use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class Supervision
{
  public function __construct(
    public ?WeekDay $weekday,
    public ?DateTimeImmutable $date,
    public int $period,
    public string $corridorShortName,
    public string $teacherShortName,
    public ?string $substituteTeacherShortName,
    public SubstitutionType $type,
  ) {}

  public function isSubstitution(): bool
  {
    return $this->type === SubstitutionType::Substitution;
  }

  public function isCancellation(): bool
  {
    return $this->type === SubstitutionType::Cancellation;
  }

  public function isBasePlan(): bool
  {
    return $this->type === SubstitutionType::BasePlan;
  }
}
