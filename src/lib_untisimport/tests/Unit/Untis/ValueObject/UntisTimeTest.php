<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit\Untis\ValueObject;

use LueBits\UntisImport\Untis\ValueObject\UntisTime;
use PHPUnit\Framework\TestCase;

class UntisTimeTest extends TestCase
{
    public function testConstructor(): void
    {
        $time = new UntisTime(8, 30);

        $this->assertSame(8, $time->hours);
        $this->assertSame(30, $time->minutes);
    }

    public function testFromString(): void
    {
        $time = UntisTime::fromString('0830');

        $this->assertSame(8, $time->hours);
        $this->assertSame(30, $time->minutes);
    }

    public function testFromStringWithLeadingZero(): void
    {
        $time = UntisTime::fromString('0030');

        $this->assertSame(0, $time->hours);
        $this->assertSame(30, $time->minutes);
    }

    public function testFromStringMidnight(): void
    {
        $time = UntisTime::fromString('0000');

        $this->assertSame(0, $time->hours);
        $this->assertSame(0, $time->minutes);
    }

    public function testFromStringEndOfDay(): void
    {
        $time = UntisTime::fromString('2359');

        $this->assertSame(23, $time->hours);
        $this->assertSame(59, $time->minutes);
    }

    public function testToDateTimeImmutable(): void
    {
        $time = new UntisTime(8, 30);
        $dateTime = $time->toDateTimeImmutable();

        $this->assertInstanceOf(\DateTimeImmutable::class, $dateTime);
        $this->assertSame('08:30', $dateTime->format('H:i'));
    }

    public function testToString(): void
    {
        $time = new UntisTime(8, 30);

        $this->assertSame('08:30', (string) $time);
    }

    public function testToStringWithSingleDigits(): void
    {
        $time = new UntisTime(1, 5);

        $this->assertSame('01:05', (string) $time);
    }

    public function testToStringMidnight(): void
    {
        $time = new UntisTime(0, 0);

        $this->assertSame('00:00', (string) $time);
    }
}