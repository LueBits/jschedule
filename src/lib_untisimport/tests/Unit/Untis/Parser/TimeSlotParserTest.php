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
use LueBits\UntisImport\Untis\Parser\TimeSlotParser;
use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\Weekday;
use InvalidArgumentException;

class TimeSlotParserTest extends TestCase
{
    private TimeSlotParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TimeSlotParser();
    }

    public function testParseValidLine(): void
    {
        // Format: Tag (1=Mo), Std-Zahl, Periode, Start, Ende (Tab-getrennt)
        $line = "1\t1\t1\t0800\t0845";
        
        $result = $this->parser->parseLine($line);

        $this->assertInstanceOf(TimeSlot::class, $result);
        $this->assertEquals(Weekday::from(1), $result->weekday);
        $this->assertEquals(1, $result->lessonCount);
        $this->assertEquals("08:00", (string)$result->startTime);
        $this->assertEquals("08:45", (string)$result->endTime);
    }

    public function testThrowsExceptionOnEmptyLine(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Time line must not be empty.');
        
        $this->parser->parseLine("   ");
    }

    public function testThrowsExceptionOnMissingColumns(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid time line: expected 5 columns.');
        
        // Nur 3 Spalten statt 5
        $this->parser->parseLine("1\t1\t1");
    }
}
