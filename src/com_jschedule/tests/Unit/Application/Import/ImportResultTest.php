<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Tests\Unit\Application\Import;

use DateTimeImmutable;
use LueBits\Component\JSchedule\Administrator\Application\Import\ImportResult;
use PHPUnit\Framework\TestCase;

class ImportResultTest extends TestCase
{
    public function testSuccessWithAllParameters(): void
    {
        $lessonSubstitutions = 5;
        $supervisionSubstitutions = 3;
        $mergedSupervisions = 2;
        $mergedLessons = 4;
        $messages = ['Entry 1 imported', 'Entry 2 imported'];

        $result = ImportResult::success(
            $lessonSubstitutions,
            $supervisionSubstitutions,
            $mergedLessons,
            $mergedSupervisions,
            $messages,
        );

        $this->assertTrue($result->success);
        $this->assertSame($lessonSubstitutions, $result->lessonSubstitutions);
        $this->assertSame($supervisionSubstitutions, $result->supervisionSubstitutions);
        $this->assertSame($mergedLessons, $result->mergedSubstitutions);
        $this->assertSame($mergedSupervisions, $result->mergedSupervisions);
        $this->assertSame($messages, $result->messages);
        $this->assertInstanceOf(DateTimeImmutable::class, $result->executedAt);
    }

    public function testSuccessWithoutOptionalParameters(): void
    {
        $lessonSubstitutions = 10;
        $supervisionSubstitutions = 5;
        $mergedLessons = 4;
        $mergedSupervisions = 2;

        $result = ImportResult::success(
            $lessonSubstitutions,
            $supervisionSubstitutions,
            $mergedLessons,
            $mergedSupervisions
        );

        $this->assertTrue($result->success);
        $this->assertSame($lessonSubstitutions, $result->lessonSubstitutions);
        $this->assertSame($supervisionSubstitutions, $result->supervisionSubstitutions);
        $this->assertSame($mergedLessons, $result->mergedSubstitutions);
        $this->assertSame($mergedSupervisions, $result->mergedSupervisions);
        $this->assertSame([], $result->messages);
        $this->assertInstanceOf(DateTimeImmutable::class, $result->executedAt);
    }

    public function testSuccessWithEmptyMessages(): void
    {
        $result = ImportResult::success(1, 2, 3, 99, []);

        $this->assertTrue($result->success);
        $this->assertSame([], $result->messages);
    }

    public function testFailureWithMessages(): void
    {
        $messages = ['Error 1', 'Error 2', 'Error 3'];

        $result = ImportResult::failure($messages);

        $this->assertFalse($result->success);
        $this->assertSame(0, $result->lessonSubstitutions);
        $this->assertSame(0, $result->supervisionSubstitutions);
        $this->assertSame(0, $result->mergedSubstitutions);
        $this->assertSame($messages, $result->messages);
        $this->assertInstanceOf(DateTimeImmutable::class, $result->executedAt);
    }

    public function testFailureWithoutLogId(): void
    {
        $messages = ['Import failed'];

        $result = ImportResult::failure($messages);

        $this->assertFalse($result->success);
        $this->assertSame($messages, $result->messages);
        $this->assertSame(0, $result->lessonSubstitutions);
        $this->assertSame(0, $result->supervisionSubstitutions);
        $this->assertSame(0, $result->mergedSubstitutions);
        $this->assertSame(0, $result->mergedSupervisions);
    }

    public function testFailureWithEmptyMessages(): void
    {
        $result = ImportResult::failure([]);

        $this->assertFalse($result->success);
        $this->assertSame([], $result->messages);
    }

    public function testExecutedAtIsSetOnSuccess(): void
    {
        $beforeCreation = new DateTimeImmutable();
        $result = ImportResult::success(1, 1, 1, 1);
        $afterCreation = new DateTimeImmutable();

        $this->assertGreaterThanOrEqual($beforeCreation, $result->executedAt);
        $this->assertLessThanOrEqual($afterCreation, $result->executedAt);
    }

    public function testExecutedAtIsSetOnFailure(): void
    {
        $beforeCreation = new DateTimeImmutable();
        $result = ImportResult::failure(['Error']);
        $afterCreation = new DateTimeImmutable();

        $this->assertGreaterThanOrEqual($beforeCreation, $result->executedAt);
        $this->assertLessThanOrEqual($afterCreation, $result->executedAt);
    }
}
