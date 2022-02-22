<?php
defined('_JEXEC') or die('Restricted access');

class MustacheFactory
{
    public static function getScheduleTemplate()
    {
        return <<<TPL
{{#data}}
{{#schedule}}
<div class="flex-container">
    <div class="dot {{important}}">&nbsp;</div>
    <div class="c2 js_tooltip">
        {{teacher_token}}
        {{#teacher_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/teacher_long}}
    </div>
    <div class="c3 js_tooltip">
        {{hour}}
        {{#block}}
            <span class="js_tooltiptext">{{.}}. Block</span>
        {{/block}}
    </div>
    <div class="c4 js_tooltip">
        {{class_token}}
        {{#class_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/class_long}}
    </div>
    <div class="c5 js_tooltip">
        {{substitute_token}}
        {{#substitute_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/substitute_long}}
    </div>
    <div class="c6 js_tooltip">
        {{lesson_token}}
        {{#lesson_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/lesson_long}}
    </div>
    <div class="c7 js_tooltip">
        {{room_token}}
        {{#room_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/room_long}}
    </div>
    <div class="c8">
        {{{hints}}}
    </div>
</div>
{{/schedule}}
{{/data}}
TPL;
    }

    public static function getHintTemplate()
    {
        return <<<TPL
{{#data}}        
{{#hint}}
    <div class="flex-container">
        {{{hint}}}
    </div>
{{/hint}}
{{/data}}
TPL;
    }

    public static function enableCssClasses(&$records)
    {
        foreach ($records as &$row) {
            $row->important = $row->important ? "new" : "";
        }
    }
}
