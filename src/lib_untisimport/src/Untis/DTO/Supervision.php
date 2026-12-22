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
use LueBits\UntisImport\Untis\Enum\Weekday;

final readonly class Supervision
{
  public function __construct(
    public ?Weekday $weekday,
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
