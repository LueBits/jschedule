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

final readonly class RawLesson
{
    public function __construct(
        public int $id,
        public string $date,
        public int $period,
        
        public bool $important,

        public ?int $lessonNumber,
        public int $coupling,

        public ?string $class,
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
