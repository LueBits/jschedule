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
use LueBits\UntisImport\Untis\Parser\CorridorParser;
use LueBits\UntisImport\Untis\Parser\TwoColumnParser;
use LueBits\UntisImport\Untis\DTO\Corridor;
use InvalidArgumentException;

class CorridorParserTest extends TestCase
{
    private CorridorParser $parser;

    protected function setUp(): void
    {
        $this->parser = new CorridorParser(new TwoColumnParser());
    }

    public function testParseValidLine(): void
    {
        $line = "A\tCorridor A";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Corridor::class, $result);
        $this->assertEquals("A", $result->shortName);
        $this->assertEquals("Corridor A", $result->longName);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "B\tCorridor B\tExtra";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("B", $result->shortName);
        $this->assertEquals("Corridor B", $result->longName);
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
        
        $this->parser->parseLine("A");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  C  \t  Corridor C  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("C", $result->shortName);
        $this->assertEquals("Corridor C", $result->longName);
    }
}
