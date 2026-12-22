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

use LueBits\UntisImport\Untis\Enum\WeekState;
use LueBits\UntisImport\Untis\ValueObject\WeekPattern;
use PHPUnit\Framework\TestCase;

class WeekPatternTest extends TestCase
{
    public function testConstructorWithValidPattern(): void
    {
        $pattern = new WeekPattern('101010');

        $this->assertInstanceOf(WeekPattern::class, $pattern);
    }

    public function testConstructorThrowsExceptionForEmptyPattern(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('WeekPattern must not be empty.');

        new WeekPattern('');
    }

    public function testConstructorThrowsExceptionForTooLongPattern(): void
    {
        $longPattern = str_repeat('1', 54);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('WeekPattern must not exceed 53 characters.');

        new WeekPattern($longPattern);
    }

    public function testConstructorThrowsExceptionForInvalidCharacters(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('WeekPattern contains invalid characters.');

        new WeekPattern('102030');
    }

    public function testToString(): void
    {
        $pattern = new WeekPattern('101010');

        $this->assertSame('101010', $pattern->toString());
    }

    public function testgetStateForWeek(): void
    {
        $pattern = new WeekPattern('101x0-');

        $this->assertSame(WeekState::Active, $pattern->getStateForWeek(1)); // '1'
        $this->assertSame(WeekState::Inactive, $pattern->getStateForWeek(2)); // '0'
        $this->assertSame(WeekState::Active, $pattern->getStateForWeek(3)); // '1'
        $this->assertSame(WeekState::Cancelled, $pattern->getStateForWeek(4)); // 'x'
        $this->assertSame(WeekState::Inactive, $pattern->getStateForWeek(5)); // '0'
        $this->assertSame(WeekState::NoData, $pattern->getStateForWeek(6)); // '-'
    }

    public function testIsActiveInWeek(): void
    {
        $pattern = new WeekPattern('101010');

        $this->assertTrue($pattern->isActiveInWeek(1)); // '1'
        $this->assertFalse($pattern->isActiveInWeek(2)); // '0'
        $this->assertTrue($pattern->isActiveInWeek(3)); // '1'
        $this->assertFalse($pattern->isActiveInWeek(4)); // '0'
        $this->assertTrue($pattern->isActiveInWeek(5)); // '1'
        $this->assertFalse($pattern->isActiveInWeek(6)); // '0'
    }

    public function testIsActiveInWeekOutOfBounds(): void
    {
        $pattern = new WeekPattern('101');

        $this->assertFalse($pattern->isActiveInWeek(4)); // beyond pattern length
        $this->assertFalse($pattern->isActiveInWeek(0)); // week 0 doesn't exist
    }

    public function testIsCancelledInWeek(): void
    {
        $pattern = new WeekPattern('10x01x');

        $this->assertFalse($pattern->isCancelledInWeek(1)); // '1'
        $this->assertFalse($pattern->isCancelledInWeek(2)); // '0'
        $this->assertTrue($pattern->isCancelledInWeek(3)); // 'x'
        $this->assertFalse($pattern->isCancelledInWeek(4)); // '0'
        $this->assertFalse($pattern->isCancelledInWeek(5)); // '1'
        $this->assertTrue($pattern->isCancelledInWeek(6)); // 'x'
    }

    public function testIsCancelledInWeekOutOfBounds(): void
    {
        $pattern = new WeekPattern('10x');

        $this->assertFalse($pattern->isCancelledInWeek(4)); // beyond pattern length
    }

    public function testHasDataForWeek(): void
    {
        $pattern = new WeekPattern('10-1x0');

        $this->assertTrue($pattern->hasDataForWeek(1)); // '1'
        $this->assertTrue($pattern->hasDataForWeek(2)); // '0'
        $this->assertFalse($pattern->hasDataForWeek(3)); // '-'
        $this->assertTrue($pattern->hasDataForWeek(4)); // '1'
        $this->assertTrue($pattern->hasDataForWeek(5)); // 'x'
        $this->assertTrue($pattern->hasDataForWeek(6)); // '0'
    }

    public function testHasDataForWeekOutOfBounds(): void
    {
        $pattern = new WeekPattern('10-');

        $this->assertFalse($pattern->hasDataForWeek(4)); // beyond pattern length
    }

    public function testGetActiveWeeks(): void
    {
        $pattern = new WeekPattern('101010');

        $this->assertSame([1, 3, 5], $pattern->getActiveWeeks());
    }

    public function testGetActiveWeeksWithNoActiveWeeks(): void
    {
        $pattern = new WeekPattern('000000');

        $this->assertSame([], $pattern->getActiveWeeks());
    }

    public function testGetActiveWeeksWithAllActive(): void
    {
        $pattern = new WeekPattern('111');

        $this->assertSame([1, 2, 3], $pattern->getActiveWeeks());
    }

    public function testEquals(): void
    {
        $pattern1 = new WeekPattern('101010');
        $pattern2 = new WeekPattern('101010');
        $pattern3 = new WeekPattern('010101');

        $this->assertTrue($pattern1->equals($pattern2));
        $this->assertFalse($pattern1->equals($pattern3));
    }

    public function testEqualsWithDifferentLengths(): void
    {
        $pattern1 = new WeekPattern('101');
        $pattern2 = new WeekPattern('1010');

        $this->assertFalse($pattern1->equals($pattern2));
    }
}
