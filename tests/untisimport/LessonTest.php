<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Lenne\Untis\Import\Schedule\Lesson;
use Lenne\Untis\Import\Untis\UDate;
use Lenne\Untis\Import\Untis\ULesson;
use Lenne\Untis\Import\Untis\WeekDay;

final class LessonTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new Lesson();

        $this->assertNotNull($sut->date);
        $this->assertNotNull($sut->teacher);
        $this->assertNotNull($sut->course);
        $this->assertNotNull($sut->subTeacher);
        $this->assertNotNull($sut->subject);
        $this->assertNotNull($sut->room);
        $this->assertNotNull($sut->subRoom);
        $this->assertNotNull($sut->subSubject);
    }

    public function test_assignCanceledLesson_empty(): void
    {
        $sut = new Lesson();
        $lesson = new ULesson();
        $date   = new UDate();
        $date->readLine("3	17.1.	20220117	24	");
        $sut->assignCanceledLesson($lesson, $date);

        $this->assertNotNull($sut->comment);
    }

    public function test_assignCanceledLesson_normal(): void
    {
        $sut = new Lesson();
        $lesson = new ULesson();
        $lesson->readLine("BenNic	1	5	BI	0.13	1142	1	7_3	--x--------------------------------------------------	0");
        $date   = new UDate();
        $date->readLine("3	17.1.	20220117	24	");
        $sut->assignCanceledLesson($lesson, $date, 'comment');

        $this->assertNotNull($sut->comment);
        $this->assertEquals('comment', $sut->comment);
        $this->assertEquals("2022-01-17", $sut->date->format('Y-m-d'));
        $this->assertEquals(WeekDay::Monday, $sut->weekDay);
        $this->assertEquals(5, $sut->hour);
        $this->assertEquals('BI', $sut->subject->token);
        $this->assertEquals('0.13', $sut->room->token);
        $this->assertEquals('BenNic', $sut->teacher->token);
    }

    public function test_assignReplacementLesson_empty(): void
    {
        $sut = new Lesson();
        $lesson = new ULesson();
        $date   = new UDate();
        $date->readLine("3	17.1.	20220117	24	");
        $sut->assignReplacementLesson($lesson, $date, 'comment');

        $this->assertNotNull($sut->comment);
        $this->assertEquals('comment', $sut->comment);
    }

    public function test_assignReplacementLesson_normal(): void
    {
        $sut = new Lesson();
        $lesson = new ULesson();
        $lesson->readLine("BenNic	1	5	BI	0.13	1142	1	7_3	--1--------------------------------------------------	0");
        $date   = new UDate();
        $date->readLine("3	17.1.	20220117	24	");
        $sut->assignReplacementLesson($lesson, $date, 'comment');

        $this->assertNotNull($sut->comment);
        $this->assertEquals('comment', $sut->comment);
        $this->assertEquals("2022-01-17", $sut->date->format('Y-m-d'));
        $this->assertEquals(WeekDay::Monday, $sut->weekDay);
        $this->assertEquals(5, $sut->hour);
        $this->assertEquals('BI', $sut->subSubject->token);
        $this->assertEquals('0.13', $sut->subRoom->token);
        $this->assertEquals('BenNic', $sut->subTeacher->token);
    }
}
