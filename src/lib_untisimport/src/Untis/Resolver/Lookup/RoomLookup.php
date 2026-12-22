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

use LueBits\UntisImport\Untis\DTO\Room;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class RoomLookup
{
    /** @var array<string, Room> */
    private array $rooms = [];

    /**
     * @param iterable<Room> $rooms
     */
    public function __construct(iterable $rooms)
    {
        foreach ($rooms as $room) {
            $this->rooms[$room->shortName] = $room;
        }
    }

    public function get(string $shortName): Room
    {
        return $this->rooms[$shortName]
            ?? throw UnknownReferenceException::room($shortName);
    }
}
