<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

final readonly class Teacher
{
  public function __construct(
    public string $shortName,
    public string $firstName,
    public string $lastName
  ) {}
}
