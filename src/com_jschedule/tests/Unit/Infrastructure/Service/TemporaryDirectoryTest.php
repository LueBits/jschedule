<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Tests\Unit\Infrastructure\Service;

use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\TemporaryDirectory;
use PHPUnit\Framework\TestCase;

define('_JEXEC', 1);

class TemporaryDirectoryTest extends TestCase
{
    public function testCreatesDirectoryUnderSystemTempDir(): void
    {
        $directory = new TemporaryDirectory();

        $this->assertIsString($directory->getPath());
        $this->assertStringStartsWith(sys_get_temp_dir() . DIRECTORY_SEPARATOR, $directory->getPath());
        $this->assertTrue(is_dir($directory->getPath()));
    }

    public function testPathContainsPrefix(): void
    {
        $directory = new TemporaryDirectory('untis');

        $this->assertStringStartsWith(sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'untis', $directory->getPath());
    }

    public function testInvalidPrefixIsDiscarded(): void
    {
        $directory = new TemporaryDirectory('../evil');

        $this->assertStringStartsWith(sys_get_temp_dir() . DIRECTORY_SEPARATOR, $directory->getPath());
        $this->assertStringNotContainsString('..', $directory->getPath());
        $this->assertStringNotContainsString('evil', $directory->getPath());
        $this->assertTrue(is_dir($directory->getPath()));
    }

    public function testEachInstanceGetsUniquePath(): void
    {
        $first = new TemporaryDirectory();
        $second = new TemporaryDirectory();

        $this->assertNotSame($first->getPath(), $second->getPath());
        $this->assertTrue(is_dir($first->getPath()));
        $this->assertTrue(is_dir($second->getPath()));
    }

    public function testGetPathIsStable(): void
    {
        $directory = new TemporaryDirectory('untis');

        $this->assertSame($directory->getPath(), $directory->getPath());
    }

    public function testCleanupRemovesDirectory(): void
    {
        $directory = new TemporaryDirectory('untis');
        $path = $directory->getPath();

        $this->assertTrue(is_dir($path));

        $directory->cleanup();

        $this->assertFalse(is_dir($path));
    }

    public function testCleanupRemovesNestedFilesAndSubdirectories(): void
    {
        $directory = new TemporaryDirectory('untis');
        $path = $directory->getPath();

        mkdir($path . DIRECTORY_SEPARATOR . 'subdir', 0700);
        file_put_contents($path . DIRECTORY_SEPARATOR . 'file.txt', 'content');
        file_put_contents($path . DIRECTORY_SEPARATOR . 'subdir' . DIRECTORY_SEPARATOR . 'nested.txt', 'content');

        $directory->cleanup();

        $this->assertFalse(is_dir($path));
        $this->assertFalse(is_dir($path . DIRECTORY_SEPARATOR . 'subdir'));
    }

    public function testRepeatedCleanupDoesNotThrow(): void
    {
        $directory = new TemporaryDirectory('untis');
        $path = $directory->getPath();

        $directory->cleanup();
        $this->assertFalse(is_dir($path));

        $directory->cleanup();
        $this->assertFalse(is_dir($path));
    }
}
