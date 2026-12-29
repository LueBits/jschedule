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

use LueBits\Component\JSchedule\Administrator\Domain\Import\LessonSubstitution;
use LueBits\Component\JSchedule\Administrator\Application\Import\Mapper\LessonImportMapper;
use LueBits\UntisImport\Untis\DTO\ResolvedSubstitution;
use Joomla\Database\DatabaseInterface;

final class LessonStageImporter extends AbstractStageImporter
{
    public function __construct(
        DatabaseInterface $db,
        private LessonImportMapper $mapper,
    ) {
        parent::__construct($db);
    }

    protected function getTableName(): string
    {
        return '#__jschedule_stage_lessons';
    }

    /**
     * @param ResolvedSubstitution[] $inputs
     * @return LessonSubstitution[]
     */
    protected function mapEntities(array $inputs): array
    {
        return $this->mapper->mapMany($inputs);
    }
}
