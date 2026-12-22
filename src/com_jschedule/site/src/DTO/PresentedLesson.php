<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\DTO;

defined('_JEXEC') or die;

final readonly class PresentedLesson
{
    public function __construct(
        public int $id,
        public bool $isImportant,
        public string $date,

        /**
         * Anzeigeperiode
         *
         * Beispiele:
         * - "1"
         * - "1/2"
         * - "3-5"
         */
        public string $periodLabel,

        /**
         * Rohstunden
         *
         * Wichtig für spätere Details/UI
         */
        public array $periods,

        public ?string $classLabel,
        public array $classes,
        public ?string $subject,
        public ?string $subSubject,

        public ?string $teacher,
        public ?string $subTeacher,

        public ?string $room,
        public ?string $subRoom,

        public ?string $hint,

        public string $recordStatus,
    ) {}
}
