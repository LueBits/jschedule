<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Resolver\Lookup;

use Lenne\UntisImport\Untis\DTO\Corridor;
use Lenne\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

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
