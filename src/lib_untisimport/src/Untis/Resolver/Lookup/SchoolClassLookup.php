<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver\Lookup;

use LueBits\UntisImport\Untis\DTO\SchoolClass;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class SchoolClassLookup
{
    /** @var array<string, SchoolClass> */
    private array $schoolClasses = [];

    /**
     * @param iterable<SchoolClass> $schoolClasses
     */
    public function __construct(iterable $schoolClasses)
    {
        foreach ($schoolClasses as $schoolClass) {
            $this->schoolClasses[$schoolClass->shortName] = $schoolClass;
        }
    }

    public function get(string $shortName): SchoolClass
    {
        return $this->schoolClasses[$shortName]
            ?? throw UnknownReferenceException::schoolClass($shortName);
    }
}
