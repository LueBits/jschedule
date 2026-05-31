<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Enum;

defined('_JEXEC') or die;

enum LessonPresentationMode: string
{
    case SINGLE = 'single';

    case CONFIGURED_GROUPS = 'configured_groups';

    case AUTO_MERGE = 'auto_merge';
}
