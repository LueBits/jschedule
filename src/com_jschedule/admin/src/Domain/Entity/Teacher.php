<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

class Teacher
{
    public function __construct(
        public readonly ?int    $id,
        public readonly string  $shortName,
        public readonly ?string $firstName,
        public readonly ?string $lastName,
    ) {}

    public function fullName(): string
    {
        return trim(($this->firstName ?? '') . ' ' . ($this->lastName ?? ''));
    }

    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            shortName: $row['short_name'],
            firstName: $row['first_name'] ?? null,
            lastName: $row['last_name']  ?? null,
        );
    }
}
