<?php

declare(strict_types=1);
namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Service;

defined('_JEXEC') or die;

final class TemporaryDirectory 
{
    public function __construct(private readonly string $path) {
        if (!is_dir($this->path)) {
            throw new \RuntimeException('Temporary directory does not exist');
        }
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