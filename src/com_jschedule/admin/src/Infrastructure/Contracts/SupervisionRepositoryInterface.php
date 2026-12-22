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

interface SupervisionRepositoryInterface
{
    public function save(array $entries): void;

    public function findByDate(\DateTimeImmutable $date): array;
}
