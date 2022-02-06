<?php

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

class HTMLInput
{
    /**
     * Displays a checkbox
     *
     * @static
     * @return html
     *
     */
    public static function checkbox($name, $value, $label="")
    {
        $html = '<input type="checkbox" name="' . $name . '" value="' . $value . '" id="' . $name . '" />';
        if (!empty($label)) {
            $html .= '&nbsp;<label for="' . $name . '">' . $label . '</label>';
        }
        return $html;
    }
}

#Use JHTML::_('input.checkbox', name, label, value)
