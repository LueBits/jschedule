<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver\Exception;

final class UnknownReferenceException extends \RuntimeException
{
    public function __construct(
        private readonly string $type,
        private readonly string $reference,
    ) {
        parent::__construct(
            sprintf(
                'Unknown %s reference "%s".',
                $type,
                $reference,
            )
        );
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public static function teacher(string $shortName): self
    {
        return new self('teacher', $shortName);
    }

    public static function corridor(string $shortName): self
    {
        return new self('corridor', $shortName);
    }

    public static function room(string $shortName): self
    {
        return new self('room', $shortName);
    }

    public static function subject(string $shortName): self
    {
        return new self('subject', $shortName);
    }

    public static function schoolClass(string $shortName): self
    {
        return new self('class', $shortName);
    }

    public static function timeSlot(string $key): self
    {
        return new self('time slot', $key);
    }
}
