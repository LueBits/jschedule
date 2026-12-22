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
use LueBits\UntisImport\Untis\Parser\SubjectParser;
use LueBits\UntisImport\Untis\Parser\TwoColumnParser;
use LueBits\UntisImport\Untis\DTO\Subject;
use InvalidArgumentException;

class SubjectParserTest extends TestCase
{
    private SubjectParser $parser;

    protected function setUp(): void
    {
        $this->parser = new SubjectParser(new TwoColumnParser());
    }

    public function testParseValidLine(): void
    {
        $line = "MA\tMathematics";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Subject::class, $result);
        $this->assertEquals("MA", $result->shortName);
        $this->assertEquals("Mathematics", $result->longName);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "EN\tEnglish\tExtra";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("EN", $result->shortName);
        $this->assertEquals("English", $result->longName);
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
        
        $this->parser->parseLine("MA");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  DE  \t  German  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("DE", $result->shortName);
        $this->assertEquals("German", $result->longName);
    }
}
