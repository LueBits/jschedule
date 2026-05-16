<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Infrastructure\Service;

defined('_JEXEC') or die;

final class ZipExtractor
{
    public function extract(string $zipPath): string
    {
        $zip = new \ZipArchive();
        $zip->open($zipPath);

        $tmpDir = sys_get_temp_dir() . '/untis_' . uniqid();
        mkdir($tmpDir);

        $zip->extractTo($tmpDir);
        $zip->close();

        return $tmpDir;
    }
}
