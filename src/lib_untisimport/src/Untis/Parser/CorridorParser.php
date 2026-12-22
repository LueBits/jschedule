<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Parser;

use LueBits\UntisImport\Untis\DTO\Corridor;

final class CorridorParser
{
    public function __construct(
        private readonly TwoColumnParser $parser
    ) {}

    public function parseLine(string $line): Corridor
    {
        return $this->parser->parseLine(
            $line,
            fn(string $short, string $name): Corridor =>
                new Corridor(
                    shortName: $short,
                    longName: $name
                )
        );
    }
}
