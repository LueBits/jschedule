<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Untisimport\Schedule\Lesson;
use \Untisimport\Untis\UDate;
use \Untisimport\Untis\ULesson;

final class LessonTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new Lesson();

        $this->assertNotNull($sut->date);
        $this->assertNotNull($sut->teacher);
        $this->assertNotNull($sut->course);
        $this->assertNotNull($sut->subTeacher);
        $this->assertNotNull($sut->lesson);
        $this->assertNotNull($sut->room);
        $this->assertNotNull($sut->subRoom);
        $this->assertNotNull($sut->subLesson);
    }

    public function test_assignPrimaryLesson_empty(): void
    {
        $sut = new Lesson();
        $lesson = new ULesson();
        $date   = new UDate();
        $sut->assignPrimaryLesson($lesson, $date);

        $this->assertNotNull($sut->comment);
    }

    public function test_assignPrimaryLesson_normal(): void
    {
        $sut = new Lesson();        
        $lesson = new ULesson();
        $lesson->readLine("BenNic	1	5	BI	0.13	1142	1	7_3	--x--------------------------------------------------	0");
        $date   = new UDate();
        $date->readLine("3	17.1.	20220117	24	");
        $sut->assignPrimaryLesson($lesson, $date);

        $this->assertNotNull($sut->comment);
        $this->assertEquals("2022-01-17", $sut->date->format('Y-m-d'));
        $this->assertEquals(1, $sut->weekDay);
        $this->assertEquals(5, $sut->hour);
    }
}
