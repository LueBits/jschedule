<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\DTO\Room;

final class RoomParser
{
    public function __construct(
        private readonly TwoColumnParser $parser
    ) {}

    public function parseLine(string $line): Room
    {
        return $this->parser->parseLine(
            $line,
            fn(string $short, string $name): Room =>
                new Room(
                    shortName: $short,
                    longName: $name
                )
        );
    }
}
