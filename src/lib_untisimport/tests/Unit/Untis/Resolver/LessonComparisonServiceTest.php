<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Tests\Unit\Untis\Resolver;

use LueBits\UntisImport\Untis\DTO\DetectedLessonChanges;
use LueBits\UntisImport\Untis\DTO\Lesson;
use LueBits\UntisImport\Untis\DTO\ProjectedLesson;
use LueBits\UntisImport\Untis\DTO\ResolvedLesson;
use LueBits\UntisImport\Untis\DTO\Room;
use LueBits\UntisImport\Untis\DTO\SchoolClass;
use LueBits\UntisImport\Untis\DTO\Subject;
use LueBits\UntisImport\Untis\DTO\Teacher;
use LueBits\UntisImport\Untis\DTO\TimeSlot;
use LueBits\UntisImport\Untis\Enum\LessonChangeType;
use LueBits\UntisImport\Untis\Enum\WeekState;
use LueBits\UntisImport\Untis\Enum\Weekday;
use LueBits\UntisImport\Untis\Resolver\LessonComparisonService;
use LueBits\UntisImport\Untis\Resolver\RegularLessonIndex;
use LueBits\UntisImport\Untis\ValueObject\LessonIdentity;
use LueBits\UntisImport\Untis\ValueObject\UntisTime;
use LueBits\UntisImport\Untis\ValueObject\WeekPattern;
use PHPUnit\Framework\TestCase;

final class LessonComparisonServiceTest extends TestCase
{
    private LessonComparisonService $service;

    protected function setUp(): void
    {
        $this->service = new LessonComparisonService();
    }

    public function testDetectChangesReturnsNullWhenLessonMatchesReference(): void
    {
        $reference = $this->createResolvedLesson();
        $lesson = new ProjectedLesson(
            $reference,
            calendarWeek: 1,
            state: WeekState::Active,
        );

        $result = $this->service->detectChanges(
            $lesson,
            $this->createRegularLessonIndex($lesson),
        );

        $this->assertNull($result);
    }

    public function testDetectChangesDetectsCancelledLesson(): void
    {
        $reference = $this->createResolvedLesson();
        $lesson = new ProjectedLesson(
            $reference,
            calendarWeek: 1,
            state: WeekState::Cancelled,
        );

        $result = $this->service->detectChanges(
            $lesson,
            new RegularLessonIndex([]),
        );

        $this->assertInstanceOf(DetectedLessonChanges::class, $result);
        $this->assertSame($lesson, $result->referenceLesson);
        $this->assertTrue($result->changes->has(LessonChangeType::Cancelled));
    }

    public function testDetectChangesDetectsAddedLessonWhenNoReference(): void
    {
        $resolvedLesson = $this->createResolvedLesson(
            teacherShortName: 'T1',
            roomShortName: 'R1',
            subjectShortName: 'S1',
            untisLessonId: 0,
        );
        $lesson = new ProjectedLesson(
            $resolvedLesson,
            calendarWeek: 1,
            state: WeekState::Active,
        );

        $result = $this->service->detectChanges(
            $lesson,
            new RegularLessonIndex([]),
        );

        $this->assertInstanceOf(DetectedLessonChanges::class, $result);
        $this->assertNull($result->lesson);
        $this->assertTrue($result->changes->has(LessonChangeType::Cancelled));
    }

    public function testDetectChangesDetectsTeacherRoomAndSubjectChanges(): void
    {
        $reference = $this->createResolvedLesson(
            teacherShortName: 'T1',
            roomShortName: 'R1',
            subjectShortName: 'S1',
            untisLessonId: 1,
        );
        $actual = $this->createResolvedLesson(
            teacherShortName: 'T2',
            roomShortName: 'R2',
            subjectShortName: 'S2',
            untisLessonId: 1,
        );

        $lesson = new ProjectedLesson(
            $actual,
            calendarWeek: 1,
            state: WeekState::Active,
        );

        $result = $this->service->detectChanges(
            $lesson,
            $this->createRegularLessonIndex(
                new ProjectedLesson(
                    $reference,
                    calendarWeek: 1,
                    state: WeekState::Active,
                )
            ),
        );

        $this->assertInstanceOf(DetectedLessonChanges::class, $result);
        $this->assertTrue($result->changes->has(LessonChangeType::TeacherChanged));
        $this->assertTrue($result->changes->has(LessonChangeType::RoomChanged));
        $this->assertTrue($result->changes->has(LessonChangeType::SubjectChanged));
        $this->assertFalse($result->changes->has(LessonChangeType::Cancelled));
        $this->assertFalse($result->changes->has(LessonChangeType::Added));
    }

    private function createResolvedLesson(
        string $teacherShortName = 'T1',
        string $roomShortName = 'R1',
        string $subjectShortName = 'S1',
        int $untisLessonId = 42,
        string $classShortName = '1A',
    ): ResolvedLesson {
        $rawLesson = new Lesson(
            teacherShortName: $teacherShortName,
            weekday: Weekday::Monday,
            period: 1,
            subjectShortName: $subjectShortName,
            roomShortName: $roomShortName,
            untisLessonId: $untisLessonId,
            classShortName: $classShortName,
            weekPattern: new WeekPattern('1'),
            couplingId: 0,
        );

        return new ResolvedLesson(
            rawLesson: $rawLesson,
            identity: new LessonIdentity(
                weekday: Weekday::Monday,
                period: 1,
                classShortName: $classShortName,
                couplingId: 42
            ),
            teacher: new Teacher($teacherShortName, 'First', 'Last'),
            room: new Room($roomShortName, 'Long ' . $roomShortName),
            subject: new Subject($subjectShortName, 'Long ' . $subjectShortName),
            class: new SchoolClass($classShortName, $classShortName),
            timeSlot: new TimeSlot(
                weekday: Weekday::Monday,
                lessonCount: 1,
                periodNumber: 1,
                startTime: UntisTime::fromString('0800'),
                endTime: UntisTime::fromString('0850'),
            ),
        );
    }

    private function createRegularLessonIndex(ProjectedLesson $reference): RegularLessonIndex
    {
        return new RegularLessonIndex([
            $reference->lesson->identity->toHash() => $reference,
        ]);
    }
}
