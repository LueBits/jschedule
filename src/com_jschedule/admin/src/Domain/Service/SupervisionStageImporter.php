<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Domain\Service;

defined('_JEXEC') or die;

use LueBits\UntisImport\Untis\DTO\ResolvedSupervision;
use LueBits\Component\JSchedule\Administrator\Domain\Import\Supervision;
use LueBits\Component\JSchedule\Administrator\Application\Import\Mapper\SupervisionImportMapper;
use Joomla\Database\DatabaseInterface;

final class SupervisionStageImporter extends AbstractStageImporter
{
    public function __construct(
        DatabaseInterface $db,
        private SupervisionImportMapper $mapper,
    ) {
        parent::__construct($db);
    }

    protected function getTableName(): string
    {
        return '#__jschedule_stage_supervisions';
    }

    /**
     * @param ResolvedSupervision[] $inputs
     * @return Supervision[]
     */
    protected function mapEntities(array $inputs): array
    {
        return $this->mapper->mapMany($inputs);
    }
}
