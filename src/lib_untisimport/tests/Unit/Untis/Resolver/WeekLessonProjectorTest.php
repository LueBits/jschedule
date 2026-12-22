<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\ProjectedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\Enum\Weekday;
use Lenne\UntisImport\Untis\Enum\WeekState;
use Lenne\UntisImport\Untis\Resolver\WeekLessonProjector;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;
use Lenne\UntisImport\Untis\ValueObject\WeekPattern;
use PHPUnit\Framework\TestCase;

class WeekLessonProjectorTest extends TestCase
{
    private WeekLessonProjector $projector;

    protected function setUp(): void
    {
        $this->projector = new WeekLessonProjector();
    }

    public function testProjectsActiveWeek(): void
    {
        $resolvedLesson = $this->createResolvedLesson('1x0-');

        $projectedLesson = $this->projector->project($resolvedLesson, 1);

        $this->assertInstanceOf(ProjectedLesson::class, $projectedLesson);
        $this->assertSame($resolvedLesson, $projectedLesson->lesson);
        $this->assertSame(1, $projectedLesson->calendarWeek);
        $this->assertSame(WeekState::Active, $projectedLesson->state);
        $this->assertTrue($projectedLesson->isActive());
    }

    public function testReturnsNullForInactiveOrNoDataWeek(): void
    {
        $resolvedLesson = $this->createResolvedLesson('1x0-');

        $this->assertNull($this->projector->project($resolvedLesson, 3));
        $this->assertNull($this->projector->project($resolvedLesson, 4));
    }

    public function testProjectsCancelledWeek(): void
    {
        $resolvedLesson = $this->createResolvedLesson('1x0-');

        $projectedLesson = $this->projector->project($resolvedLesson, 2);

        $this->assertInstanceOf(ProjectedLesson::class, $projectedLesson);
        $this->assertSame(WeekState::Cancelled, $projectedLesson->state);
        $this->assertFalse($projectedLesson->isActive());
    }

    private function createResolvedLesson(string $pattern): ResolvedLesson
    {
        $lesson = new Lesson(
            teacherShortName: 'TCH',
            weekday: Weekday::Monday,
            period: 1,
            subjectShortName: 'SUB',
            roomShortName: 'R1',
            untisLessonId: 123,
            classShortName: 'CLS',
            weekPattern: new WeekPattern($pattern),
            couplingId: 0,
        );

        return new ResolvedLesson(
            rawLesson: $lesson,
            identity: new LessonIdentity(
                weekday: Weekday::Monday,
                period: 1,
                classShortName: 'CLS',
                couplingId: 42
            ),
            teacher: null,
            room: null,
            subject: null,
            class: null,
            timeSlot: new TimeSlot(
                weekday: Weekday::Monday,
                lessonCount: 45,
                periodNumber: 1,
                startTime: UntisTime::fromString('0800'),
                endTime: UntisTime::fromString('0845'),
            ),
        );
    }
}
