<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UTeacherTest extends TestCase
{

    public function test_getFullName_normal_1(): void
    {
        $sut = new \Untisimport\Untis\UTeacher("token", "first", "last");
        $expected = "first last";

        $this->assertEquals($expected, $sut->getFullName());
    }


    public function test_getFullName_normal_2(): void
    {
        $sut = new \Untisimport\Untis\UTeacher("token");
        $sut->firstName = "first";
        $sut->lastName = "last";
        $expected = "first last";

        $this->assertEquals($expected, $sut->getFullName());
    }

    public function test_getFullName_empty(): void
    {
        $sut = new \Untisimport\Untis\UTeacher();
        $expected = "";

        $this->assertEquals($expected, $sut->getFullName());
    }

    public function test_constructor_normal(): void
    {
        $sut = new \Untisimport\Untis\UTeacher("token", "first", "last");

        $this->assertEquals("token", $sut->token);
        $this->assertEquals("first", $sut->firstName);
        $this->assertEquals("last", $sut->lastName);
    }
}
