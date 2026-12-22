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

final readonly class CoupledLesson
{
    /**
     * @param string[] $classes
     */
    public function __construct(
        public string $date,

        public int $period,

        public ?int $lessonNumber,

        public int $coupling,

        public array $classes,

        public string $classLabel,

        public ?string $subject,
        public ?string $subSubject,

        public ?string $teacher,
        public ?string $subTeacher,

        public ?string $room,
        public ?string $subRoom,

        public ?string $hint,

        public string $recordStatus,

        public bool $important,
    ) {}
}
