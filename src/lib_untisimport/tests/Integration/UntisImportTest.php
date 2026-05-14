<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\UntisImport;
use Lenne\UntisImport\Untis\DTO\ResolvedLesson;

final class UntisImportTest extends TestCase
{
    public function testCanResolveLessonsFromFixtureDirectory(): void
    {
        $fixtureDir = realpath(__DIR__ . '/../fixtures/basic');
        $this->assertIsString($fixtureDir);

        $untis = UntisImport::fromDirectory($fixtureDir);
        $lessons = $untis->getResolvedLessons();

        $this->assertIsArray($lessons);
        $this->assertCount(2593, $lessons);
        $this->assertInstanceOf(ResolvedLesson::class, $lessons[0]);

        $firstLesson = $lessons[0];

        $this->assertSame('AppAnd', $firstLesson->rawLesson->teacherShortName);
        $this->assertSame('MA', $firstLesson->rawLesson->subjectShortName);
        $this->assertSame('0.13', $firstLesson->rawLesson->roomShortName);
        $this->assertSame('9/3', $firstLesson->rawLesson->classShortName);
        $this->assertStringContainsString('x', $firstLesson->rawLesson->weekPattern->toString());

        $this->assertSame('AppAnd', $firstLesson->teacher->shortName);
        $this->assertSame('MA', $firstLesson->subject->shortName);
        $this->assertSame('0.13', $firstLesson->room->shortName);

        print_r($lessons);
    }
}
