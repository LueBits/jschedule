<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit\Untis\Parser;

use PHPUnit\Framework\TestCase;
use LueBits\UntisImport\Untis\Parser\RoomParser;
use LueBits\UntisImport\Untis\Parser\TwoColumnParser;
use LueBits\UntisImport\Untis\DTO\Room;
use InvalidArgumentException;

class RoomParserTest extends TestCase
{
    private RoomParser $parser;

    protected function setUp(): void
    {
        $this->parser = new RoomParser(new TwoColumnParser());
    }

    public function testParseValidLine(): void
    {
        $line = "101\tRoom 101";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Room::class, $result);
        $this->assertEquals("101", $result->shortName);
        $this->assertEquals("Room 101", $result->longName);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "102\tRoom 102\tExtra";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("102", $result->shortName);
        $this->assertEquals("Room 102", $result->longName);
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Line cannot be empty.');
        
        $this->parser->parseLine("   ");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Line must contain at least 2 tab separated columns.');
        
        $this->parser->parseLine("101");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  201  \t  Room 201  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("201", $result->shortName);
        $this->assertEquals("Room 201", $result->longName);
    }
}
