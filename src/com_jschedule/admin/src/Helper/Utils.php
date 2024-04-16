<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Lenne\Component\JSchedule\Administrator\Helper;

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

final class Utils
{
    public static function shortenHint($string, $length, $html = true): string
    {
        $string = strip_tags($string);
        if (strlen($string) > $length) {
            if ($html) {
                $original = $string;
            }

            // Truncates the string
            $string = substr($string, 0, $length);

            // Appends ellipses and optionally wraps in a hoverable span
            if ($html) {
                $string = '<span title="' . $original . '">' . $string . '&hellip;</span>';
            } else {
                $string .= '...';
            }
        }

        return $string;
    }
}
