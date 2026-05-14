<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\UntisImport;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\Enum\WeekState;
use Lenne\UntisImport\Untis\Resolver\WeekLessonProjector;

final class WeekLessonProjectorIntegrationTest extends TestCase
{
    public function testCanProjectResolvedLessonFromFixtureData(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $lessons = $untis->getResolvedLessons();

        $this->assertIsArray($lessons);
        $this->assertCount(2593, $lessons);
        $this->assertInstanceOf(ResolvedLesson::class, $lessons[0]);

        $lesson = $lessons[0];
        $projector = new WeekLessonProjector();

        $projectedLesson = $projector->project($lesson, 34);

        $this->assertNotNull($projectedLesson);
        $this->assertSame(34, $projectedLesson->calendarWeek);
        $this->assertSame(WeekState::Cancelled, $projectedLesson->state);
        $this->assertSame('AppAnd', $projectedLesson->lesson->rawLesson->teacherShortName);
        $this->assertStringContainsString('x', $projectedLesson->lesson->rawLesson->weekPattern->toString());

        $this->assertNull($projector->project($lesson, 1));
    }
}
