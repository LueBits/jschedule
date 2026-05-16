<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use Lenne\UntisImport\Untis\DTO\ResolvedSubstitution;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\Component\JSchedule\Administrator\Application\Import\MergeResult;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;

final class ImportMergeService
{
    public function __construct(
        private ScheduleRepositoryInterface $scheduleRepo
    ) {}

    /**
     * @param ResolvedSubstitution[] $lessonSubs
     * @param ResolvedSupervision[] $supervisionSubs
     */
    public function merge(array $lessonSubs, array $supervisionSubs): MergeResult
    {
        $insert = [];
        $conflicts = [];
        $ignored = [];

        $allEntries = array_merge($lessonSubs, $supervisionSubs);

        foreach ($allEntries as $entry) {

            $hash = $this->getHash($entry);

            $existing = $this->scheduleRepo->findByHash($hash);

            if ($existing === null) {
                $insert[] = $this->map($entry, $hash);
                continue;
            }

            // 🔥 OPTION B: Conflict Detection
            if ($this->isDifferent($existing, $entry)) {
                $conflicts[] = [
                    'incoming' => $entry,
                    'existing' => $existing,
                    'hash' => $hash,
                ];
                continue;
            }

            $ignored[] = $hash;
        }

        return new MergeResult($insert, $conflicts, $ignored);
    }

    private function getHash(object $entry): string
    {
        return hash('sha256', serialize($entry));
    }

    private function isDifferent(object $existing, object $incoming): bool
    {
        // minimal initial version
        return serialize($existing) !== serialize($incoming);
    }

    private function map(object $entry, string $hash): array
    {
        return [
            'entry_hash' => $hash,
            'entry_date' => $entry->getDate(),
            'payload' => json_encode($entry),
        ];
    }
}
