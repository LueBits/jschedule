<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Service;

defined('_JEXEC') or die;

final class ZipExtractor
{
    private const MAX_FILES = 100;
    private const MAX_ENTRY_SIZE = 10 * 1024 * 1024;
    private const MAX_TOTAL_SIZE = 50 * 1024 * 1024;

    public function extract(string $zipPath): TemporaryDirectory
    {
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::RDONLY) !== true) {
            throw new \RuntimeException('Unable to open ZIP archive');
        }

        $temporaryDirectory = null;

        try {
            if ($zip->numFiles > self::MAX_FILES) {
                throw new \RuntimeException('Too many files in archive');
            }
            $totalSize = 0;

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $name = $zip->getNameIndex($i);

                if ($stat === false || $name === false) {
                    throw new \RuntimeException('Invalid Zip entry');
                }

                $this->validateEntryName($name);
                $size = (int) ($stat['size'] ?? 0);

                if ($size > self::MAX_ENTRY_SIZE) {
                    throw new \RuntimeException('ZIP entry too large');
                }

                $totalSize += $size;

                if ($totalSize > self::MAX_TOTAL_SIZE) {
                    throw new \RuntimeException('Archive too large');
                }

                if (($stat['encryption_method'] ?? 0) !== 0) {
                    throw new \RuntimeException('Encrypted ZIP entries are not allowed');
                }
                $opsys = 0;
                $attributes = 0;

                if ($zip->getExternalAttributesIndex(
                    $i,
                    $opsys,
                    $attributes
                )) {
                    // check for suspicious files/links
                    if (
                        $opsys === \ZipArchive::OPSYS_UNIX &&
                        (($attributes >> 16) & 0170000) === 0120000
                    ) {
                        throw new \RuntimeException('Symbolic links are not supported');
                    }
                }
            }
            $baseDirectory = sys_get_temp_dir();
            if (!is_dir($baseDirectory) || !is_writable($baseDirectory)) {
                throw new \RuntimeException('Temporary directory is unavailable or not writable');
            }

            $directoryPath = $baseDirectory . DIRECTORY_SEPARATOR . '/untis_' . bin2hex(random_bytes(16));
            if (!mkdir($directoryPath, 0700)) {
                throw new \RuntimeException('Unable to create temporary directory');
            }
            $temporaryDirectory = new TemporaryDirectory($directoryPath);

            $this->extractEntries($zip, $directoryPath);
            return $temporaryDirectory;
        } catch (\Throwable $exception) {
            $temporaryDirectory?->cleanup();
            throw $exception;
        } finally {
            $zip->close();
        }
    }

    private function validateEntryName(string $name): void
    {
         if ($name === '' || str_contains($name, "\0") || preg_match('/[\x00-\x1F\x7F]/', $name) || str_starts_with($name, '/') || str_contains($name, '\\') || preg_match('/^[a-zA-Z]:/', $name)) {
            throw new \RuntimeException('Invalid ZIP entry name');
        }
        $parts = preg_split('/[\/\\\\]+/', $name);
        foreach ($parts as $part) {
            if ($part === '.' || $part === '..') {
                throw new \RuntimeException('Path traversal detected in ZIP entry name');
            }
        }
    }

        private function extractEntries(\ZipArchive $zip, string $directory): void
    {
        $totalSize = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if ($name === false) {
                throw new \RuntimeException('Invalid ZIP entry');
            }

            $target = $directory . '/' . $name;
            $isDirectory = str_ends_with($name, '/');
            $folder = $isDirectory ? $target : dirname($target);

            if (!is_dir($folder) && !mkdir($folder, 0700, true)) {
                throw new \RuntimeException('Unable to create directory');
            }
            if ($isDirectory) {
                continue;
            }

            $input = $zip->getStreamIndex($i);
            $$output = $input === false ? false : fopen($target, 'xb');
            if ($output === false) {
                throw new \RuntimeException('Unable to create file for ZIP entry');
            }

            try {
                $size = 0;
                while (!feof($input)) {
                    $chunk = fread($input, 8192);
                    if ($chunk === false) {
                        throw new \RuntimeException('Error reading ZIP entry');
                    }

                    $size += strlen($chunk);
                    $totalSize += strlen($chunk);
                    
                    if ($size > self::MAX_ENTRY_SIZE || $totalSize >self::MAX_TOTAL_SIZE) {
                        throw new \RuntimeException('ZIP entry or total size exceeds limit');
                    }

                    if (fwrite($output, $chunk) !== strlen($chunk)) {
                        throw new \RuntimeException('Error writing ZIP entry to file');
                    }
                }
                if ($size !== $zip->statIndex($i)['size']) {
                    throw new \RuntimeException('ZIP entry size mismatch');
                }
            } finally {
                fclose($input);
                fclose($output);
            }
    }
  }
}