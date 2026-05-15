<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Parser;

use Lenne\UntisImport\Untis\DTO\SchoolClass;

final class SchoolClassParser
{
    public function __construct(
        private readonly TwoColumnParser $parser
    ) {}

    public function parseLine(string $line): SchoolClass
    {
        return $this->parser->parseLine(
            $line,
            fn(string $short, string $name): SchoolClass =>
                new SchoolClass(
                    shortName: $short,
                    longName: $name
                )
        );
    }
}
