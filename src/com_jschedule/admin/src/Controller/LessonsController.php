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

final class LessonsController extends BaseController implements ContainerAwareInterface
{
    protected $text_prefix = 'COM_JSCHEDULE_LESSONS';

    public function getModel($name = 'Lesson', $prefix = 'Administrator', $config = ['ignore_request' => true])
    {
        // 'Lesson' entspricht dem Modell für einen einzelnen Datensatz (AdminModel/FormModel)
        return parent::getModel($name, $prefix, $config);
    }
}
