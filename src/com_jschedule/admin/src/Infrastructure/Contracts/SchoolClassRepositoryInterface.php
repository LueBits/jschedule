<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Infrastructure\Contracts;

defined('_JEXEC') or die;

interface SchoolClassRepositoryInterface
{
    public function findAll(): array;
    public function findAllWithUsage(): array;
    public function upsert(array $entries): void;
    public function updateLongName(int $id, ?string $longName): void;
    public function delete(int $id): void;
}
