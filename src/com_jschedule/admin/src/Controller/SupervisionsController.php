<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\DI\ContainerAwareInterface;

final class SupervisionsController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_SUPERVISIONS';

    public function getModel($name = 'Supervision', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        return parent::getModel($name, $prefix, $config);
    }
}
