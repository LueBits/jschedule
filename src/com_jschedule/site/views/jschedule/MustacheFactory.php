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
        {{teacher}}
        <span class="js_tooltiptext">{{teacher_forename}} {{teacher_surname}}</span>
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
        {{sub_teacher}}
        <span class="js_tooltiptext">{{sub_teacher_forename}} {{sub_teacher_surname}}</span>
    </div>
    <div class="c6 js_tooltip">
        {{sub_subject_token}}
    </div>
    <div class="c7 js_tooltip">
        {{#hl_room}}
            <span class="js_highlight">
        {{/hl_room}}
        {{sub_room_token}}
        {{#hl_room}}
            </span>
        {{/hl_room}}
        {{#sub_room_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/sub_room_long}}
    </div>
    <div class="c8">
        {{{hints}}}
    </div>
</div>
{{/schedule}}
{{/data}}
TPL;
    }

    public static function getSupervisionTemplate()
    {
        return <<<TPL
{{#data}}
{{#supervision}}
<div class="flex-container">
    <div class="s1 js_tooltip">
        {{#del}}
            <del>
        {{/del}}
        {{teacher}}
        {{#del}}
            </del>
        {{/del}}
        <span class="js_tooltiptext">{{teacher_forename}} {{teacher_surname}}</span>
    </div>
    <div class="s2 js_tooltip">
        {{hour_label}}
    </div>
    <div class="s3 js_tooltip">
        {{sub_teacher}}
        <span class="js_tooltiptext">{{sub_teacher_forename}} {{sub_teacher_surname}}</span>
    </div>
    <div class="s4 js_tooltip">
        {{corridor_long}}
        <span class="js_tooltiptext">{{corridor_token}} {{corridor_long}}</span>
    </div>
</div>
{{/supervision}}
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

    public static function getSumTemplate()
    {
        return <<<TPL
{{#data}}        
{{#sum}}
    <div class="flex-container">
        Letzte Änderung: {{{sum}}}
    </div>
{{/sum}}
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
