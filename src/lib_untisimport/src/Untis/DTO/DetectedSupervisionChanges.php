<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\DTO;

use Lenne\UntisImport\Untis\ValueObject\SupervisionChanges;

final readonly class DetectedSupervisionChanges
{
    public function __construct(
        public ResolvedSupervision $supervision,
        public SupervisionChanges $changes,
        public ?ResolvedSupervision $referenceSupervision = null,
    ) {
    }
}
