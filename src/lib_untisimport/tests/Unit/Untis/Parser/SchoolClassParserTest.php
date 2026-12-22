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
use LueBits\UntisImport\Untis\Parser\SchoolClassParser;
use LueBits\UntisImport\Untis\Parser\TwoColumnParser;
use LueBits\UntisImport\Untis\DTO\SchoolClass;
use InvalidArgumentException;

class SchoolClassParserTest extends TestCase
{
    private SchoolClassParser $parser;

    protected function setUp(): void
    {
        $this->parser = new SchoolClassParser(new TwoColumnParser());
    }

    public function testParseValidLine(): void
    {
        $line = "5A\tClass 5A";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(SchoolClass::class, $result);
        $this->assertEquals("5A", $result->shortName);
        $this->assertEquals("Class 5A", $result->longName);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "6B\tClass 6B\tExtra";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("6B", $result->shortName);
        $this->assertEquals("Class 6B", $result->longName);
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
        
        $this->parser->parseLine("5A");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  7C  \t  Class 7C  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("7C", $result->shortName);
        $this->assertEquals("Class 7C", $result->longName);
    }
}
