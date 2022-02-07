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

    public function test_constructor_empty(): void
    {
        $sut = new \Untisimport\Untis\UTeacher();

        $this->assertEquals("", $sut->token);
        $this->assertEquals("", $sut->firstName);
        $this->assertEquals("", $sut->lastName);
    }

    /**
     * @dataProvider readLineProvider
     */
    public function test_readLine_normal(string $input, string $token, string $firstName, string $lastName): void
    {
        $sut = new \Untisimport\Untis\UTeacher();
        $result = $sut->readLine($input);
        $this->assertTrue($result);
        $this->assertEquals($token, $sut->token);
        $this->assertEquals($firstName, $sut->firstName);
        $this->assertEquals($lastName, $sut->lastName);
    }

    public function test_readLine_empty(): void
    {
        $sut = new \Untisimport\Untis\UTeacher();
        $result = $sut->readLine("");
        $this->assertFalse($result);
    }

    public function test_readLine_error(): void
    {
        $sut = new \Untisimport\Untis\UTeacher();
        $result = $sut->readLine("no tabs");
        $this->assertFalse($result);
    }

    public function readLineProvider(): array
    {
        return [
            ["JanTho	Jandt		Thomas", "JanTho", "Thomas", "Jandt"],
            ["A	Ausfall		", "A", "", "Ausfall"]
        ];
    }

    public function test_assign(): void
    {
        $sut    = new \Untisimport\Untis\UTeacher("token", "first", "last");
        $other  = new \Untisimport\Untis\UTeacher("otherToken", "otherFirst", "otherLast");
        $sut->assign($other);
        $this->assertEquals("otherToken", $other->token);
        $this->assertEquals("otherFirst", $other->firstName);
        $this->assertEquals("otherLast", $other->lastName);
    }
}
