<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\DI\ContainerAwareInterface;

final class MasterdataController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_MASTERDATA';
}
