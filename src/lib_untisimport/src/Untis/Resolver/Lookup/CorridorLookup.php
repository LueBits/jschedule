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

use LueBits\UntisImport\Untis\DTO\Corridor;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class CorridorLookup
{
    /** @var array<string, Corridor> */
    private array $corridors = [];

    /**
     * @param iterable<Corridor> $corridors
     */
    public function __construct(iterable $corridors)
    {
        foreach ($corridors as $Corridor) {
            $this->corridors[$Corridor->shortName] = $Corridor;
        }
    }

    public function get(string $shortName): Corridor
    {
        return $this->corridors[$shortName]
            ?? throw UnknownReferenceException::corridor($shortName);
    }
}
