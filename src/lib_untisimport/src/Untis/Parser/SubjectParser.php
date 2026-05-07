<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\DTO\Subject;

final class CorridorParser
{
    public function __construct(
        private readonly TwoColumnParser $parser
    ) {}

    public function parseLine(string $line): Subject
    {
        return $this->parser->parseLine(
            $line,
            fn(string $short, string $name): Subject =>
                new Subject(
                    shortName: $short,
                    longName: $name
                )
        );
    }
}
