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
use LueBits\UntisImport\Untis\Parser\SupervisionParser;
use LueBits\UntisImport\Untis\DTO\Supervision;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Enum\SubstitutionType;
use InvalidArgumentException;

class SupervisionParserTest extends TestCase
{
    private SupervisionParser $parser;

    protected function setUp(): void
    {
        $this->parser = new SupervisionParser();
    }

    public function testParseValidBasePlanLine(): void
    {
        // Format: weekday/date, period, area, teacher, substituteTeacher, type
        // Type 0 = BasePlan
        $line = "1\t1\tA\tMUL\t\t0";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Supervision::class, $result);
        $this->assertEquals(Weekday::from(1), $result->weekday);
        $this->assertNull($result->date);
        $this->assertEquals(1, $result->period);
        $this->assertEquals("A", $result->corridorShortName);
        $this->assertEquals("MUL", $result->teacherShortName);
        $this->assertNull($result->substituteTeacherShortName);
        $this->assertEquals(SubstitutionType::BasePlan, $result->type);
        $this->assertTrue($result->isBasePlan());
    }

    public function testParseValidSubstitutionLine(): void
    {
        // Type 1 = Substitution - uses date instead of weekday
        $line = "20260510\t2\tB\tSMI\tBRO\t1";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(2, $result->period);
        $this->assertEquals("B", $result->corridorShortName);
        $this->assertEquals("SMI", $result->teacherShortName);
        $this->assertEquals("BRO", $result->substituteTeacherShortName);
        $this->assertNotNull($result->date);
        $this->assertNull($result->weekday);
        $this->assertEquals(SubstitutionType::Substitution, $result->type);
        $this->assertTrue($result->isSubstitution());
    }

    public function testParseValidCancellationLine(): void
    {
        // Type 2 = Cancellation
        $line = "20260511\t3\tC\tBRO\t\t2";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(SubstitutionType::Cancellation, $result->type);
        $this->assertTrue($result->isCancellation());
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Supervision line must not be empty.');
        
        $this->parser->parseLine("   ");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid supervision line: expected 6 columns.');
        
        $this->parser->parseLine("1\t1\tA\tMUL");
    }

    public function testThrowsExceptionOnInvalidDate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid supervision date "invalid".');
        
        // Type 1 = Substitution uses date format
        $this->parser->parseLine("invalid\t1\tA\tMUL\t\t1");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  1  \t  1  \t  A  \t  MUL  \t    \t  0  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("MUL", $result->teacherShortName);
        $this->assertNull($result->substituteTeacherShortName);
    }
}
