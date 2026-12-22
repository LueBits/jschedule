<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use LueBits\UntisImport\Infrastructure\TsvFileIterator;
use LueBits\UntisImport\Untis\Parser\TimeSlotParser;
use LueBits\UntisImport\Untis\DTO\TimeSlot;

final class TimeSlotParserTest extends TestCase
{
    private TimeSlotParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TimeSlotParser();
    }

    public function testCanReadTeachersFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $iterator = new TsvFileIterator($fixtureDir . DIRECTORY_SEPARATOR . 'time.txt');

        foreach ($iterator as $lineNumber => $line) {
            $timeSlot = $this->parser->parseLine($line);
        }
    }
}
