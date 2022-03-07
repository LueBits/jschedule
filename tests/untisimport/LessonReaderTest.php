<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Untisimport\Untis\LessonReader;
use \Untisimport\Untis\UDate;
use \Untisimport\Untis\ULesson;

final class LessonReaderTest extends TestCase
{
    private $sut;

    protected function setUp(): void
    {
        $this->sut = new LessonReader(dirname(__FILE__) . "./testdata");
    }
    protected function tearDown(): void
    {
        unset($this->sut);
    }

    public function test_construct(): void
    {
        $this->assertTrue($this->sut->status);
    }

    public function test_read_testdata(): void
    {
        $lessons = $this->sut->readLessons();
        $this->assertNotNull($lessons);
        $this->assertCount(12, $lessons);
    }
}
