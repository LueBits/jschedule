<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

class SchoolClass
{
    public function __construct(
        public readonly ?int    $id,
        public readonly string  $shortName,
        public readonly ?string $longName,
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            shortName: $row['short_name'],
            longName: $row['long_name'] ?? null,
        );
    }
}
