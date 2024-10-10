<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Lenne\Untis\Import\Untis\UntisReader;

final class UntisReaderTest extends TestCase
{
    private UntisReader $sut;

    protected function setUp(): void
    {
        $this->sut = new UntisReader(dirname(__FILE__) . DIRECTORY_SEPARATOR . "testdata");
    }
    protected function tearDown(): void
    {
        unset($this->sut);
    }

    public function test_construct(): void
    {
        $this->assertTrue($this->sut->status);
    }

    public function test_readLessons(): void
    {
        $lessons = $this->sut->readLessons();

        $this->assertNotNull($lessons);
        $this->assertCount(158, $lessons);
    }

    public function test_readSuperVisions(): void
    {
        $supervisions = $this->sut->readSuperVisions();

        $this->assertNotNull($supervisions);
        $this->assertCount(8, $supervisions);
    }
}
