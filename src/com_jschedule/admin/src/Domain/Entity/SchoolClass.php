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

class SchoolClass implements ArraySerializable
{
    public function __construct(
        public readonly ?int    $id,
        public readonly string  $shortName,
        public readonly ?string $longName,
    ) {}

    public static function fromArray(array $row): static
    {
        return new self(
            id: (int) $row['id'],
            shortName: $row['short_name'],
            longName: $row['long_name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'short_name'  => $this->shortName,
            'long_name'   => $this->longName,
        ];
    }
}
