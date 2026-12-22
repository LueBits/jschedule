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
use LueBits\UntisImport\Untis\Parser\LessonParser;
use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\Enum\Weekday;
use InvalidArgumentException;

class LessonParserTest extends TestCase
{
    private LessonParser $parser;

    protected function setUp(): void
    {
        $this->parser = new LessonParser();
    }

    public function testParseValidLineWithoutCouplingId(): void
    {
        // Format: teacher, weekday, period, subject, room, lessonId, ?, class, weekPattern
        $line = "MUL\t1\t1\tMA\t101\t42\t0\t5A\t111111";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(Lesson::class, $result);
        $this->assertEquals("MUL", $result->teacherShortName);
        $this->assertEquals(Weekday::from(1), $result->weekday);
        $this->assertEquals(1, $result->period);
        $this->assertEquals("MA", $result->subjectShortName);
        $this->assertEquals("101", $result->roomShortName);
        $this->assertEquals(42, $result->untisLessonId);
        $this->assertEquals("5A", $result->classShortName);
        $this->assertEquals("111111", $result->weekPattern->toString());
        $this->assertEquals(0, $result->couplingId);
        $this->assertTrue($result->isRegularLesson());
    }

    public function testParseValidLineWithCouplingId(): void
    {
        $line = "MUL\t2\t2\tEN\t102\t43\t0\t5B\t111111\t99";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("MUL", $result->teacherShortName);
        $this->assertEquals(Weekday::from(2), $result->weekday);
        $this->assertEquals(2, $result->period);
        $this->assertEquals(99, $result->couplingId);
    }

    public function testParseLineWithZeroLessonId(): void
    {
        $line = "SMI\t3\t3\tDE\t103\t0\t0\t6A\t111111";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals(0, $result->untisLessonId);
        $this->assertFalse($result->isRegularLesson());
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Lesson line must not be empty.');
        
        $this->parser->parseLine("   ");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid lesson line: expected at least 9 columns.');
        
        $this->parser->parseLine("MUL\t1\t1\tMA\t101");
    }

    public function testParsesWithTrimmedWhitespace(): void
    {
        $line = "  BRO  \t  1  \t  1  \t  FR  \t  104  \t  44  \t  0  \t  7C  \t  111111  ";
        
        $result = $this->parser->parseLine($line);

        $this->assertEquals("BRO", $result->teacherShortName);
        $this->assertEquals("FR", $result->subjectShortName);
        $this->assertEquals("104", $result->roomShortName);
    }
}
