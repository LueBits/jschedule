<?php

/**
 * @package     JSchedule
 * @subpackage  lib_untisimport
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\UntisImport\Untis\Resolver\Lookup;

use LueBits\UntisImport\Untis\DTO\Teacher;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class TeacherLookup
{
    /** @var array<string, Teacher> */
    private array $teachers = [];

    /**
     * @param iterable<Teacher> $teachers
     */
    public function __construct(iterable $teachers)
    {
        foreach ($teachers as $teacher) {
            $this->teachers[$teacher->shortName] = $teacher;
        }
    }

    public function get(string $shortName): Teacher
    {
        return $this->teachers[$shortName]
            ?? throw UnknownReferenceException::teacher($shortName);
    }
}
