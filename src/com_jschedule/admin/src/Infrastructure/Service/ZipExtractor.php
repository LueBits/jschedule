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
    private const MAX_BYTES = 100 * 1024 * 1024;

    public function extract(string $zipFile, string $tmpDir, array $filterExtensions): void
    {
        if (is_link($tmpDir) || !is_dir($tmpDir) || (new \FilesystemIterator($tmpDir))->valid()) {
            throw new \RuntimeException('Temp-Verzeichnis muss existieren und leer sein');
        }

        $total    = 0;

        $zip = new \ZipArchive();

        if ($zip->open($zipFile, \ZipArchive::CHECKCONS) !== true) {
            throw new \RuntimeException('Ungültiges Archiv');
        }

        try {
            if ($zip->numFiles < 1 || $zip->numFiles > self::MAX_FILES) {
                throw new \RuntimeException('Unzulässige Anzahl Einträge');
            }

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);

                // Verbietet absolute Pfade, "..", Dotfiles, Backslashes, Sonderzeichen
                if (
                    $name === false
                    || !preg_match('#^(?:[A-Za-z0-9_-][A-Za-z0-9_. -]*/)*(?:[A-Za-z0-9_-][A-Za-z0-9_. -]*)?$#D', $name)
                ) {
                    throw new \RuntimeException('Unzulässiger Pfad im Archiv');
                }

                if (str_ends_with($name, '/')) {
                    continue;
                }

                if (!in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), $filterExtensions, true)) {
                    throw new \RuntimeException('Unzulässiger Dateityp');
                }

                $target = $tmpDir . DIRECTORY_SEPARATOR . $name;
                if (!is_dir(dirname($target)) && !mkdir(dirname($target), 0700, true)) {
                    throw new \RuntimeException('Verzeichnis nicht anlegbar');
                }

                $in = $zip->getStream($name);
                if ($in === false) {
                    throw new \RuntimeException('Entpacken fehlgeschlagen');
                }

                $out = fopen($target, 'xb');
                if ($out === false) {
                    fclose($in);
                    throw new \RuntimeException('Zieldatei nicht anlegbar');
                }
                try {
                    $written = 0;

                    while (!feof($in)) {
                        $chunk = fread($in, 8192);

                        if ($chunk === false || fwrite($out, $chunk) !== strlen($chunk)) {
                            throw new \RuntimeException('Lese- oder Schreibfehler');
                        }

                        $written += strlen($chunk);
                        $total   += strlen($chunk);

                        if ($total > self::MAX_BYTES) {
                            throw new \RuntimeException('Archiv zu groß');
                        }
                    }
                } finally {
                    fclose($in);
                    fclose($out);
                }

                if ($written !== ($zip->statIndex($i)['size'] ?? -1)) {
                    throw new \RuntimeException('Datei unvollständig');
                }
            }
        } finally {
            $zip->close();
        }
    }
}
