<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Untisimport\Untis\WeekDay;

final class ULessonTest extends TestCase
{
    public function test_constructor_normal(): void
    {
        $sut = new \Untisimport\Untis\ULesson("subject");

        $this->assertEquals("subject", $sut->subjectToken);
    }

    public function test_constructor_empty(): void
    {
        $sut = new \Untisimport\Untis\ULesson();

        $this->assertEquals("", $sut->subjectToken);
    }

    public function test_getClassKey_empty(): void
    {
        $sut = new \Untisimport\Untis\ULesson("");
        $expected = "1-1-0-";

        $this->assertEquals($expected, $sut->getClassKey(1));
    }

    public function test_getTeacherKey_empty(): void
    {
        $sut = new \Untisimport\Untis\ULesson("");
        $expected = "1-1-0-";

        $this->assertEquals($expected, $sut->getTeacherKey(1));
    }

    public function test_getClassKey_normal_2(): void
    {
        $sut = new \Untisimport\Untis\ULesson("token");
        $sut->weekDay = WeekDay::Friday;
        $sut->classHour = 2;
        $sut->classToken = "9/3";
        $expected = "1-5-2-9/3";

        $this->assertEquals($expected, $sut->getClassKey(1));
    }

    public function test_getTeacherKey_normal_2(): void
    {
        $sut = new \Untisimport\Untis\ULesson("token");
        $sut->weekDay = WeekDay::Friday;
        $sut->classHour = 2;
        $sut->teacherToken = "hero";
        $expected = "1-5-2-hero";

        $this->assertEquals($expected, $sut->getTeacherKey(1));
    }

    /**
     * @dataProvider readLineProvider
     */
    public function test_readLine_normal(
        string $input,
        string $teacherToken,
        int $weekDay,
        int $classHour,
        string $subjectToken,
        string $roomToken,
        int $lessonCode,
        string $classToken,
        string $weekCode
    ): void {
        $sut = new \Untisimport\Untis\ULesson();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($teacherToken, $sut->teacherToken);
        $this->assertEquals($weekDay, $sut->weekDay);
        $this->assertEquals($classHour, $sut->classHour);
        $this->assertEquals($subjectToken, $sut->subjectToken);
        $this->assertEquals($roomToken, $sut->roomToken);
        $this->assertEquals($lessonCode, $sut->lessonCode);
        $this->assertEquals($classToken, $sut->classToken);
        $this->assertEquals($weekCode, $sut->weekCode);
    }

    public function test_readLine_empty(): void
    {
        $sut = new \Untisimport\Untis\ULesson();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new \Untisimport\Untis\ULesson();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public function readLineProvider(): array
    {
        return [
            ["BenNic	1	5	BI	0.13	1142	1	7_3	--x--------------------------------------------------	0", "BenNic", 1, 5, "BI", "0.13", 1142, "7_3", "--x--------------------------------------------------"],
            ["BecKer	2	4	MU	Mu	547	0	12b	--1--------------------------------------------------	3", "BecKer", 2, 4, "MU", "Mu", 547, "12b", "--1--------------------------------------------------"],
            ["BerAxe	1	7	EG	1.13	748	0	8/2	--1--------------------------------------------------	0", "BerAxe", 1, 7, "EG", "1.13", 748, "8/2", "--1--------------------------------------------------"]
        ];
    }
}
