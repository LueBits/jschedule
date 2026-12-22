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
use LueBits\UntisImport\Untis\Parser\TeacherParser;
use LueBits\UntisImport\Untis\DTO\Teacher;
use InvalidArgumentException;

class TeacherParserTest extends TestCase
{
    private TeacherParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TeacherParser();
    }

    public function testParseInfoLine(): void
    {
        $line = "!Information			";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Teacher::class, $result);
        $this->assertEquals("!Information", $result->shortName);
        $this->assertEquals("", $result->firstName);
        $this->assertEquals("", $result->lastName);
    }

    public function testParseValidLine(): void
    {
        $line = "MUL\tMüller\t\tMaria";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Teacher::class, $result);
        $this->assertEquals("MUL", $result->shortName);
        $this->assertEquals("Maria", $result->firstName);
        $this->assertEquals("Müller", $result->lastName);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "SMI\tSmith\tExtra\tJohn";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("SMI", $result->shortName);
        $this->assertEquals("John", $result->firstName);
        $this->assertEquals("Smith", $result->lastName);
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Teacher line cannot be empty.');
        
        $this->parser->parseLine("");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Teacher line must contain at least 3 tab separated columns.');
        
        $this->parser->parseLine("MUL\tMaria");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  BRO  \t  Brown\t  \t  Peter  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("BRO", $result->shortName);
        $this->assertEquals("Peter", $result->firstName);
        $this->assertEquals("Brown", $result->lastName);
    }
}
