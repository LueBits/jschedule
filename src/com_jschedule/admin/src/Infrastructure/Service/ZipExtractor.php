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
