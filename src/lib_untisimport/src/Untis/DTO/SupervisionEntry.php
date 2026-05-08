<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use DateTimeImmutable;
use Lenne\UntisImport\Untis\Enum\SupervisionType;
use Lenne\UntisImport\Untis\Enum\WeekDay;

final readonly class SupervisionEntry
{
  public function __construct(
    public ?WeekDay $weekday,
    public ?DateTimeImmutable $date,
    public int $period,
    public string $areaShortName,
    public string $teacherShortName,
    public ?string $substituteTeacherShortName,
    public SupervisionType $type,
  ) {}

  public function isSubstitution(): bool
  {
    return $this->type === SupervisionType::Substitution;
  }

  public function isCancellation(): bool
  {
    return $this->type === SupervisionType::Cancellation;
  }

  public function isBasePlan(): bool
  {
    return $this->type === SupervisionType::BasePlan;
  }
}
