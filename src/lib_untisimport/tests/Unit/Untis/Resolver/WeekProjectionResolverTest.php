<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit\Untis\Resolver;

use Lenne\UntisImport\Untis\DTO\Lesson;
use Lenne\UntisImport\Untis\DTO\ProjectedWeek;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\TimeSlot;
use Lenne\UntisImport\Untis\Enum\WeekDay;
use Lenne\UntisImport\Untis\Resolver\WeekProjectionResolver;
use Lenne\UntisImport\Untis\ValueObject\LessonIdentity;
use Lenne\UntisImport\Untis\ValueObject\UntisTime;
use Lenne\UntisImport\Untis\ValueObject\WeekPattern;
use PHPUnit\Framework\TestCase;

class WeekProjectionResolverTest extends TestCase
{
    private WeekProjectionResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new WeekProjectionResolver();
    }

    public function testProjectsResolvedLessonsIntoProjectedWeekGroupedByWeekday(): void
    {
        $lessons = [
            $this->createResolvedLesson(
                weekPattern: '1',
                weekday: WeekDay::Monday,
                period: 2,
                untisLessonId: 101,
            ),
            $this->createResolvedLesson(
                weekPattern: '1',
                weekday: WeekDay::Monday,
                period: 1,
                untisLessonId: 102,
            ),
            $this->createResolvedLesson(
                weekPattern: '1',
                weekday: WeekDay::Friday,
                period: 3,
                untisLessonId: 103,
            ),
            $this->createResolvedLesson(
                weekPattern: '0',
                weekday: WeekDay::Tuesday,
                period: 1,
                untisLessonId: 104,
            ),
        ];

        $projectedWeek = $this->resolver->project($lessons, 1);

        $this->assertInstanceOf(ProjectedWeek::class, $projectedWeek);
        $this->assertSame(1, $projectedWeek->calendarWeek);
        $this->assertCount(2, $projectedWeek->days);

        $monday = $projectedWeek->days[0];
        $friday = $projectedWeek->days[1];

        $this->assertSame(WeekDay::Monday, $monday->weekday);
        $this->assertCount(2, $monday->lessons);
        $this->assertSame(1, $monday->lessons[0]->lesson->timeSlot->periodNumber);
        $this->assertSame(2, $monday->lessons[1]->lesson->timeSlot->periodNumber);

        $this->assertSame(WeekDay::Friday, $friday->weekday);
        $this->assertCount(1, $friday->lessons);
        $this->assertSame(3, $friday->lessons[0]->lesson->timeSlot->periodNumber);
    }

    public function testSkipsInactiveAndNoDataLessonsWhenProjectingWeek(): void
    {
        $lessons = [
            $this->createResolvedLesson(
                weekPattern: '0',
                weekday: WeekDay::Monday,
                period: 1,
                untisLessonId: 201,
            ),
            $this->createResolvedLesson(
                weekPattern: '-',
                weekday: WeekDay::Tuesday,
                period: 2,
                untisLessonId: 202,
            ),
            $this->createResolvedLesson(
                weekPattern: '1',
                weekday: WeekDay::Wednesday,
                period: 3,
                untisLessonId: 203,
            ),
        ];

        $projectedWeek = $this->resolver->project($lessons, 1);

        $this->assertCount(1, $projectedWeek->days);
        $this->assertSame(WeekDay::Wednesday, $projectedWeek->days[0]->weekday);
        $this->assertCount(1, $projectedWeek->days[0]->lessons);
        $this->assertSame(203, $projectedWeek->days[0]->lessons[0]->lesson->rawLesson->untisLessonId);
    }

    private function createResolvedLesson(string $weekPattern, WeekDay $weekday, int $period, int $untisLessonId): ResolvedLesson
    {
        $lesson = new Lesson(
            teacherShortName: 'TCH',
            weekday: $weekday,
            period: $period,
            subjectShortName: 'SUB',
            roomShortName: 'R1',
            untisLessonId: $untisLessonId,
            classShortName: 'CLS',
            weekPattern: new WeekPattern($weekPattern),
            couplingId: 0,
        );

        return new ResolvedLesson(
            rawLesson: $lesson,
            identity: new LessonIdentity(
                untisLessonId: $untisLessonId,
                weekday: $weekday,
                period: $period,
                classShortName: 'CLS',
            ),
            teacher: null,
            room: null,
            subject: null,
            class: null,
            timeSlot: new TimeSlot(
                weekDay: $weekday,
                lessonCount: 45,
                periodNumber: $period,
                startTime: UntisTime::fromString('0800'),
                endTime: UntisTime::fromString('0845'),
            ),
        );
    }
}
