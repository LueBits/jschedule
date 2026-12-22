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

use LueBits\UntisImport\Untis\DTO\Subject;
use LueBits\UntisImport\Untis\Resolver\Exception\UnknownReferenceException;

final class SubjectLookup
{
    /** @var array<string, Subject> */
    private array $subjects = [];

    /**
     * @param iterable<Subject> $subjects
     */
    public function __construct(iterable $subjects)
    {
        foreach ($subjects as $subject) {
            $this->subjects[$subject->shortName] = $subject;
        }
    }

    public function get(string $shortName): Subject
    {
        return $this->subjects[$shortName]
            ?? throw UnknownReferenceException::subject($shortName);
    }
}
