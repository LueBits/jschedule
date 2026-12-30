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

            for ($i = 0; $i < $zip->numFiles; $i++){
                $stat = $zip->statIndex($i);
                $name = $zip->getNameIndex($i);

                if ($stat === false ||$name === false) {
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
                $opsys = null;
                $attrinbutes = 0;

                if ($zip->getExternalAttributesIndex(
                    $i,
                    $opsys,
                    $attrinbutes
                )) {
                    if (($opsys === \ZipArchive::OPSYS_UNIX && ($attrinbutes >> 16) & 0170000) === 0120000) {
                        throw new \RuntimeException('Symblic links are not allowed in ZIP archives');
                    }
                }
            }
            $tmpDir = sys_get_temp_dir() . '/untis_' . bin2hex(random_bytes(16));
            if (!mkdir($tmpDir, 0700)) {
                throw new \RuntimeException('Unable to create temporary directory');
            }
            if (!$zip->extractTo($tmpDir)) {
                throw new \RuntimeException('ZIP extraction failed');
            }
            return $tmpDir;
        } finally {
            $zip->close();
        }
    }
}