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
use LueBits\UntisImport\Untis\Parser\WeekDefinitionParser;
use LueBits\UntisImport\Untis\DTO\WeekDefinition;
use InvalidArgumentException;

class WeekDefinitionParserTest extends TestCase
{
    private WeekDefinitionParser $parser;

    protected function setUp(): void
    {
        $this->parser = new WeekDefinitionParser();
    }

    public function testParseValidLine(): void
    {
        // Format: calendarWeek, displayDate, weekStartDate(Ymd), schoolWeek
        $line = "1\tWeek 1\t20260105\t1";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(WeekDefinition::class, $result);
        $this->assertEquals(1, $result->calendarWeek);
        $this->assertEquals("Week 1", $result->displayDate);
        $this->assertEquals(2026, $result->weekStartDate->format('Y'));
        $this->assertEquals(1, $result->weekStartDate->format('m'));
        $this->assertEquals(5, $result->weekStartDate->format('d'));
        $this->assertEquals(1, $result->schoolWeek);
    }

    public function testParseLineWithExtraColumns(): void
    {
        $line = "15\tWeek 15\t20260414\t15\tExtra";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(15, $result->calendarWeek);
        $this->assertEquals("Week 15", $result->displayDate);
        $this->assertEquals(15, $result->schoolWeek);
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Date line must not be empty.');
        
        $this->parser->parseLine("   ");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid date line: expected 4 columns.');
        
        $this->parser->parseLine("1\tWeek 1\t20260105");
    }

    public function testThrowsExceptionOnInvalidDate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid UNTIS date "invalid".');
        
        $this->parser->parseLine("1\tWeek 1\tinvalid\t1");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  52  \t  Week 52  \t  20261224  \t  52  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(52, $result->calendarWeek);
        $this->assertEquals("Week 52", $result->displayDate);
        $this->assertEquals(52, $result->schoolWeek);
    }

    public function testParsesVariousYears(): void
    {
        $line = "20\tWeek 20\t20250519\t20";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(2025, $result->weekStartDate->format('Y'));
    }

    public function testParsesVariousMonths(): void
    {
        $line = "3\tWeek 3\t20260715\t3";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(7, $result->weekStartDate->format('m'));
        $this->assertEquals(15, $result->weekStartDate->format('d'));
    }
}
