<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

class Teacher implements ArraySerializable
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

    public static function fromArray(array $row): static
    {
        return new self(
            id: (int) $row['id'],
            shortName: $row['short_name'],
            firstName: $row['first_name'] ?? null,
            lastName: $row['last_name']  ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'short_name'  => $this->shortName,
            'first_name'  => $this->firstName,
            'last_name'   => $this->lastName,
        ];
    }
}
