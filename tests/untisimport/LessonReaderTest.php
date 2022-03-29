<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Untisimport\Untis\LessonReader;

final class LessonReaderTest extends TestCase
{
    private $sut;

    protected function setUp(): void
    {
        $this->sut = new LessonReader(dirname(__FILE__) . DIRECTORY_SEPARATOR . "testdata");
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
        $this->assertCount(152, $lessons);
    }
}
