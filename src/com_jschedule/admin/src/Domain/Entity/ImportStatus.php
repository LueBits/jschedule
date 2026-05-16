<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

enum ImportStatus: string
{
    case RUNNING = 'running';
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case WARNING = 'warning';
}
