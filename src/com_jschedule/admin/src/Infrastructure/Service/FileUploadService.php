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

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;
use RuntimeException;

final class FileUploadService
{
    private const ALLOWED_EXTENSION = 'zip';

    public function uploadZip(array $file): string
    {
        $this->validateUpload($file);

        $this->validateExtension($file['name']);

        $this->validateMimeType($file['tmp_name']);

        $this->validateFileSize((int) $file['size']);

        $targetDirectory = $this->getTargetDirectory();

        $targetPath = $this->buildTargetPath($targetDirectory);

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_MOVE_FAILED')
            );
        }

        return $targetPath;
    }

    private function validateUpload(array $file): void
    {
        if (empty($file)) {
            throw new RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_MISSING')
            );
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                $this->resolveUploadError((int) $file['error'])
            );
        }

        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_INVALID')
            );
        }
    }

    private function validateExtension(string $filename): void
    {
        $extension = strtolower(
            pathinfo($filename, PATHINFO_EXTENSION)
        );

        if ($extension !== self::ALLOWED_EXTENSION) {
            throw new RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_INVALID_EXTENSION')
            );
        }
    }

    private function validateMimeType(string $tmpFile): void
    {
        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($tmpFile);

        if ($mimeType === false) {
            throw new \RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_MIME_CHECK_FAILED')
            );
        }

        $allowedMimeTypes = [
            'application/zip',
            'application/x-zip-compressed',
            'multipart/x-zip',
        ];

        if (!in_array($mimeType, $allowedMimeTypes, true)) {
            throw new \RuntimeException(
                Text::_('COM_JSCHEDULE_UPLOAD_INVALID_MIME')
            );
        }
    }

    private function validateFileSize(int $size): void
    {
        $componentParams = ComponentHelper::getParams('com_jschedule');

        $maxMegaBytes = (int) $componentParams->get(
            'max_import_size_mb',
            10
        );

        $maxBytes = $maxMegaBytes * 1024 * 1024;

        if ($size > $maxBytes) {
            throw new RuntimeException(
                Text::sprintf(
                    'COM_JSCHEDULE_UPLOAD_TOO_LARGE',
                    $maxMegaBytes
                )
            );
        }
    }

    private function getTargetDirectory(): string
    {
        $directory = JPATH_ADMINISTRATOR . '/cache/com_jschedule';

        if (!Folder::exists($directory)) {
            Folder::create($directory);
        }

        return $directory;
    }

    private function buildTargetPath(string $directory): string
    {
        $filename = sprintf(
            'import_%s.zip',
            bin2hex(random_bytes(16))
        );

        return $directory . '/' . $filename;
    }

    private function resolveUploadError(int $errorCode): string
    {
        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE
            => Text::_('COM_JSCHEDULE_UPLOAD_TOO_LARGE'),

            UPLOAD_ERR_PARTIAL
            => Text::_('COM_JSCHEDULE_UPLOAD_PARTIAL'),

            UPLOAD_ERR_NO_FILE
            => Text::_('COM_JSCHEDULE_UPLOAD_MISSING'),

            default
            => Text::_('COM_JSCHEDULE_UPLOAD_FAILED'),
        };
    }
}
