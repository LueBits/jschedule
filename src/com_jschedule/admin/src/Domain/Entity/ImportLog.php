<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

use DateTimeImmutable;

class ImportLog
{
    public readonly string $importHash;

    public function __construct(
        public readonly ?int              $id,
        public readonly DateTimeImmutable $startedAt,
        public ?DateTimeImmutable         $endedAt,
        public readonly string            $sourceFile,
        public ImportStatus               $status,
        public int                        $entriesCount,
        public readonly ?string           $createdBy,
        string $importHash = ''
    ) {
        $this->importHash = empty($importHash)
            ? $this->computeHash()
            : $importHash;
    }

    private function computeHash(): string
    {
        $raw = implode('|', [
            $this->sourceFile,
            $this->startedAt->format('Y-m-d H:i:s'),
            $this->createdBy ?? '',
        ]);

        return substr(md5($raw), 0, 32); // md5 = 32 Zeichen, substr eigentlich unnötig
    }

    public  function withId(int $id): self
    {
        return new self(
            id: $id,
            startedAt: $this->startedAt,
            endedAt: $this->endedAt,
            sourceFile: $this->sourceFile,
            status: $this->status,
            entriesCount: $this->entriesCount,
            createdBy: $this->createdBy,
            importHash: $this->importHash
        );
    }

    public static function fromArray(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            importHash: $row['import_hash'],
            startedAt: new DateTimeImmutable($row['started_at']),
            endedAt: isset($row['ended_at']) ? new DateTimeImmutable($row['ended_at']) : null,
            sourceFile: $row['source_file'],
            status: $row['status'],
            entriesCount: (int) $row['entries_count'],
            createdBy: $row['created_by'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'import_hash'   => $this->importHash,
            'started_at'    => $this->startedAt->format('Y-m-d H:i:s'),
            'ended_at'      => $this->endedAt?->format('Y-m-d H:i:s'),
            'source_file'   => $this->sourceFile,
            'status'        => $this->status->value,
            'entries_count' => $this->entriesCount,
            'created_by'    => $this->createdBy,
        ];
    }
}
