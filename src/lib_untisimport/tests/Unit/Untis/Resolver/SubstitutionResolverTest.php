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
use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;
use Lenne\UntisImport\Untis\DTO\Room;
use Lenne\UntisImport\Untis\DTO\SchoolClass;
use Lenne\UntisImport\Untis\DTO\Subject;
use Lenne\UntisImport\Untis\DTO\Teacher;
use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\Enum\LessonChangeType;
use Lenne\UntisImport\Untis\Enum\WeekState;
use Lenne\UntisImport\Untis\Enum\Weekday;
use Lenne\UntisImport\Untis\Resolver\LessonComparisonService;
use Lenne\UntisImport\Untis\Resolver\SubstitutionProjectionResolver;
use Lenne\UntisImport\Untis\Resolver\SubstitutionResolver;
use Lenne\UntisImport\Untis\Resolver\WeekDateResolver;
use Lenne\UntisImport\Untis\Resolver\WeekLessonProjector;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;
use Lenne\UntisImport\Untis\ValueObject\SubstitutionIdentity;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;
use Lenne\UntisImport\Untis\ValueObject\WeekPattern;
use PHPUnit\Framework\TestCase;

final class SubstitutionResolverTest extends TestCase
{
    private SubstitutionResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new SubstitutionResolver(
            new WeekLessonProjector(),
            new LessonComparisonService(),
            new SubstitutionProjectionResolver(new WeekDateResolver()),
        );
    }

    public function testResolveReturnsEmptyArrayWhenAllLessonsAreInactiveOrNoData(): void
    {
        $lesson = $this->createResolvedLesson(
            weekPattern: '-',
            untisLessonId: 1,
        );

        $substitutions = $this->resolver->resolve([
            $lesson,
        ], calendarWeek: 1, year: 2026);

        $this->assertSame([], $substitutions);
    }

    public function testResolveReturnsResolvedSubstitutionWhenProjectedLessonDiffersFromReference(): void
    {
        $reference = $this->createResolvedLesson(
            teacherShortName: 'T1',
            roomShortName: 'R1',
            subjectShortName: 'S1',
            weekPattern: 'x'
        );

        $substitution = $this->createResolvedLesson(
            teacherShortName: 'T2',
            roomShortName: 'R2',
            subjectShortName: 'S2',
        );

        $substitutions = $this->resolver->resolve([
            $reference,
            $substitution,
        ], calendarWeek: 1, year: 2026);

        $this->assertCount(1, $substitutions);
        $resolvedSubstitution = $substitutions[0];
        $this->assertInstanceOf(ResolvedSubstitution::class, $resolvedSubstitution);
        $this->assertTrue($resolvedSubstitution->changes->has(LessonChangeType::RoomChanged));
        $this->assertTrue($resolvedSubstitution->changes->has(LessonChangeType::SubjectChanged));
        $this->assertTrue($resolvedSubstitution->changes->has(LessonChangeType::TeacherChanged));
        $this->assertSame('T1', $resolvedSubstitution->teacher->shortName);
        $this->assertSame('T2', $resolvedSubstitution->substituteTeacher->shortName);
        $this->assertSame('R1', $resolvedSubstitution->room->shortName);
        $this->assertSame('R2', $resolvedSubstitution->substituteRoom->shortName);
        $this->assertSame('S1', $resolvedSubstitution->subject->shortName);
        $this->assertSame('S2', $resolvedSubstitution->substituteSubject->shortName);
    }

    private function createResolvedLesson(
        string $teacherShortName = 'T1',
        string $roomShortName = 'R1',
        string $subjectShortName = 'S1',
        int $untisLessonId = 42,
        string $classShortName = '1A',
        string $weekPattern = '1',
    ): ResolvedLesson {
        $rawLesson = new Lesson(
            teacherShortName: $teacherShortName,
            weekday: Weekday::Monday,
            period: 1,
            subjectShortName: $subjectShortName,
            roomShortName: $roomShortName,
            untisLessonId: $untisLessonId,
            classShortName: $classShortName,
            weekPattern: new WeekPattern($weekPattern),
            couplingId: 0,
        );

        return new ResolvedLesson(
            rawLesson: $rawLesson,
            identity: new LessonIdentity(
                weekday: Weekday::Monday,
                period: 1,
                classShortName: $classShortName,
                couplingId: 12
            ),
            teacher: new Teacher($teacherShortName, 'First', 'Last'),
            room: new Room($roomShortName, 'Room ' . $roomShortName),
            subject: new Subject($subjectShortName, 'Subject ' . $subjectShortName),
            class: new SchoolClass($classShortName, 'Class ' . $classShortName),
            timeSlot: new TimeSlot(
                weekday: Weekday::Monday,
                lessonCount: 45,
                periodNumber: 1,
                startTime: UntisTime::fromString('0800'),
                endTime: UntisTime::fromString('0850'),
            ),
        );
    }
}
