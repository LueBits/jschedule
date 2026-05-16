<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Domain\Entity;

defined('_JEXEC') or die;

enum ImportType: string
{
    case MANUAL = 'manual';
    case IMPORTED = 'imported';
    case FROZEN = 'frozen';
}
