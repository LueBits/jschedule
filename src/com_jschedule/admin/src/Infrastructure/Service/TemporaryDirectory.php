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

use Joomla\CMS\Log\Log;

defined('_JEXEC') or die;

final class TemporaryDirectory
{
    private readonly string $path;

    public function __construct(string $prefix = '')
    {
        $sanitizedPrefix = preg_replace('/[^A-Za-z0-9_-]/', '', $prefix);
        if ($sanitizedPrefix !== $prefix) {
            $sanitizedPrefix = '';
        }
        $this->path = self::createPath($sanitizedPrefix);
    }

    public function __destruct()
    {
        try {
            $this->cleanup();
        } catch (\Throwable $e) {
            Log::add($e->getMessage(), Log::ERROR, 'com_jschedule');
        }
    }

    private static function createPath(string $prefix): string
    {
        $baseDirectory = sys_get_temp_dir();
        if (!is_dir($baseDirectory) || !is_writable($baseDirectory)) {
            throw new \RuntimeException('Temporary directory is unavailable or not writable');
        }

        $directoryPath = $baseDirectory . DIRECTORY_SEPARATOR . $prefix . bin2hex(random_bytes(16));
        if (!mkdir($directoryPath, 0700)) {
            throw new \RuntimeException('Unable to create temporary directory');
        }
        return $directoryPath;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function cleanup(): void
    {
        if (!is_dir($this->path)) {
            return;
        }
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($iterator as $item) {
            if ($item->isLink() || $item->isFile()) {
                if (!unlink($item->getPathname())) {
                    throw new \RuntimeException('Failed to delete file: ' . $item->getPathname());
                }
            } elseif ($item->isDir()) {
                if (!rmdir($item->getPathname())) {
                    throw new \RuntimeException('Failed to delete directory: ' . $item->getPathname());
                }
            }
        }
        if (!rmdir($this->path)) {
            throw new \RuntimeException('Failed to delete temporary directory: ' . $this->path);
        }
    }
}
