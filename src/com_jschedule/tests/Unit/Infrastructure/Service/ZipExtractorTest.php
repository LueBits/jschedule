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

use LueBits\Component\JSchedule\Administrator\Infrastructure\Service\ZipExtractor;
use PHPUnit\Framework\TestCase;

if (!defined('_JEXEC')) {
    define('_JEXEC', 1);
}

class ZipExtractorTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'zipex_' . uniqid();
        @mkdir($this->tmpDir, 0700, true);
    }

    protected function tearDown(): void
    {
        $this->cleanTmpDir();
    }

    private function cleanTmpDir(): void
    {
        if (is_dir($this->tmpDir)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($this->tmpDir, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($iterator as $item) {
                if ($item->isLink() || $item->isFile()) {
                    @unlink($item->getPathname());
                } elseif ($item->isDir()) {
                    @rmdir($item->getPathname());
                }
            }
            @rmdir($this->tmpDir);
        }
    }

    private function createZip(string $path, array $entries): void
    {
        $zip = new \ZipArchive();
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        foreach ($entries as $entry) {
            $zip->addFromString($entry['name'], $entry['data'] ?? '');
        }
        $zip->close();
    }

    private function createZipPath(): string
    {
        return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'zipex_' . uniqid() . '.zip';
    }

    public function testExtractValidZip(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [
            ['name' => 'a.txt', 'data' => 'hello'],
            ['name' => 'sub/b.txt', 'data' => 'world'],
        ]);

        $extractor = new ZipExtractor();
        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'a.txt');
        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'sub/b.txt');
        $this->assertEquals('hello', file_get_contents($this->tmpDir . DIRECTORY_SEPARATOR . 'a.txt'));
        $this->assertEquals('world', file_get_contents($this->tmpDir . DIRECTORY_SEPARATOR . 'sub/b.txt'));

        $this->cleanupZip($zipPath);
    }

    public function testExtractTooManyFiles(): void
    {
        $zipPath = $this->createZipPath();
        $entries = [];
        for ($i = 0; $i < 101; $i++) {
            $entries[] = ['name' => 'file' . $i . '.txt', 'data' => 'content'];
        }
        $this->createZip($zipPath, $entries);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unzulässige Anzahl Einträge');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->cleanupZip($zipPath);
    }

    public function testExtractInvalidExtension(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'a.exe', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unzulässiger Dateityp');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->cleanupZip($zipPath);
    }

    public function testExtractCaseInsensitiveExtension(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'a.TXT', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'a.TXT');

        $this->cleanupZip($zipPath);
    }

    public function testExtractAbsolutePathInZip(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => '/etc/passwd', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unzulässiger Pfad im Archiv');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->cleanupZip($zipPath);
    }

    public function testExtractDotdotPathInZip(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => '../evil.txt', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unzulässiger Pfad im Archiv');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->cleanupZip($zipPath);
    }

    public function testExtractBackslashPathInZip(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'sub\\evil.txt', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unzulässiger Pfad im Archiv');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->cleanupZip($zipPath);
    }

    public function testExtractNonExistentZip(): void
    {
        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Ungültiges Archiv');

        $extractor->extract(sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nonexistent.zip', $this->tmpDir, ['txt']);
    }

    public function testExtractDirectoryEntryOnly(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'sub/', 'data' => '']]);

        $extractor = new ZipExtractor();
        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->assertFalse(is_dir($this->tmpDir . DIRECTORY_SEPARATOR . 'sub'));

        $this->cleanupZip($zipPath);
    }

    public function testExtractNonEmptyTmpDir(): void
    {
        $existingFile = $this->tmpDir . DIRECTORY_SEPARATOR . 'existing.txt';
        @file_put_contents($existingFile, 'existing');

        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'a.txt', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Temp-Verzeichnis muss existieren und leer sein');

        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        @unlink($existingFile);
        $this->cleanupZip($zipPath);
    }

    public function testExtractSymlinkTmpDir(): void
    {
        $symlinkDir = $this->tmpDir . DIRECTORY_SEPARATOR . '_symlink';
        if (!@symlink(sys_get_temp_dir(), $symlinkDir)) {
            $this->markTestSkipped('Cannot create symlink on this system');
            return;
        }

        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [['name' => 'a.txt', 'data' => 'content']]);

        $extractor = new ZipExtractor();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Temp-Verzeichnis muss existieren und leer sein');

        $extractor->extract($zipPath, $symlinkDir, ['txt']);

        @unlink($symlinkDir);
        $this->cleanupZip($zipPath);
    }

    public function testExtractNestedDirectoryStructure(): void
    {
        $zipPath = $this->createZipPath();
        $this->createZip($zipPath, [
            ['name' => 'a/b/c/d.txt', 'data' => 'deep'],
        ]);

        $extractor = new ZipExtractor();
        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'a/b/c/d.txt');
        $this->assertEquals('deep', file_get_contents($this->tmpDir . DIRECTORY_SEPARATOR . 'a/b/c/d.txt'));

        $this->cleanupZip($zipPath);
    }

    public function testExtractSuccessfulWithExactSize(): void
    {
        $zipPath = $this->createZipPath();
        $content = 'exact content';
        $this->createZip($zipPath, [['name' => 'exact.txt', 'data' => $content]]);

        $extractor = new ZipExtractor();
        $extractor->extract($zipPath, $this->tmpDir, ['txt']);

        $this->assertFileExists($this->tmpDir . DIRECTORY_SEPARATOR . 'exact.txt');
        $this->assertEquals($content, file_get_contents($this->tmpDir . DIRECTORY_SEPARATOR . 'exact.txt'));

        $this->cleanupZip($zipPath);
    }

    private function cleanupZip(string $path): void
    {
        if (is_file($path)) {
            @unlink($path);
        }
    }
}