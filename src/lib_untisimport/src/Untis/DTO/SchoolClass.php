<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

final readonly class SchoolClass
{
  public function __construct(
    public string $shortName,
    public string $longName
  ) {}
}
