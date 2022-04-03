<?php

function shortenHint($string, $length, $html = true)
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

