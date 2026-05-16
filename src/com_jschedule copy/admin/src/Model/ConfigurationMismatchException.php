<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 */

namespace Joomla\Component\Jschedule\Administrator\Model;

defined('_JEXEC') or die;

use RuntimeException;

/**
 * Exception for configuration mismatches in com_jschedule.
 *
 * @since  1.0.0
 */
class ConfigurationMismatchException extends RuntimeException {}
