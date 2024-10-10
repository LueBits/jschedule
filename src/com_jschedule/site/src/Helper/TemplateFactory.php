<?php
namespace Lenne\Component\JSchedule\Site\Helper;

defined('_JEXEC') or die('Restricted access');

class TemplateFactory
{
    public static function getScheduleTemplate()
    {
        return <<<TPL
{{#data}}
{{#schedule_enabled}}
<div class="flex-container heading">
    <div class="c1" id="c1"><a href='#' onclick="tableOrdering('important','desc','c1');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="!">!<span class="_"></span></a></div>
    <div class="c2" id="c2"><a href='#' onclick="tableOrdering('teacher','desc','c2');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Lehrer">Lehrer<span class="_"></span></a></div>
    <div class="c3" id="c3"><a href='#' onclick="tableOrdering('hour','desc','c3');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Std.">Std.<span class="_"></span></a></div>
    <div class="c4" id="c4"><a href='#' onclick="tableOrdering('class','desc','c4');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Kurs">Kurs<span class="_"></span></a></div>
    <div class="c5" id="c5"><a href='#' onclick="tableOrdering('substitute','desc','c5');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Vertretung">Vertretung<span class="_"></span></a></div>
    <div class="c6" id="c6"><a href='#' onclick="tableOrdering('lesson','desc','c6');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Fach">Fach<span class="_"></span></a></div>
    <div class="c7" id="c7"><a href='#' onclick="tableOrdering('room','desc','c7');return false;" class="hasPopover" title='' data-content="Sortiere nach dieser Spalte" data-placement="top" data-original-title="Raum">Raum<span class="_"></span></a></div>
</div>
{{/schedule_enabled}}
{{#schedule}}
<div class="flex-container {{important}}">
    <div class="dot {{important}}">&nbsp;</div>
    <div data-content="Lehrer" class="c2 responsive js_tooltip">
        {{teacher}}
        <span class="js_tooltiptext">{{teacher_forename}} {{teacher_surname}}</span>
    </div>
    <div data-content="Stunde" class="c3 responsive js_tooltip">
        {{hour}}
        {{#block}}
            <span class="js_tooltiptext">{{.}}. Block</span>
        {{/block}}
    </div>
    <div data-content="Kurs" class="c4 responsive js_tooltip">
        {{class_token}}
        {{#class_long}}
            <span class="js_tooltiptext">{{.}}</span>
        {{/class_long}}
    </div>
    <div data-content="Vertretung" class="c5 responsive js_tooltip">
        {{sub_teacher}}
        <span class="js_tooltiptext">{{sub_teacher_forename}} {{sub_teacher_surname}}</span>
    </div>
    <div data-content="Fach" class="c6 responsive js_tooltip">
        {{sub_subject_token}}
    </div>
    <div data-content="Raum" class="c7 responsive js_tooltip">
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
    <div data-content="Hinweis" class="c8 responsive">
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
{{#supervision_enabled}}
<h2>Pausenaufsicht</h2>
<div class="flex-container heading">
    <div class="s1">Lehrer</div>
    <div class="s2">Zeit</div>
    <div class="s3">Vertretung</div>
    <div class="s4">Ort</div>
</div>
{{/supervision_enabled}}
{{#supervision}}
<div class="flex-container">
    <div data-content="Lehrer" class="s1 responsive js_tooltip">
        {{#del}}
            <del>
        {{/del}}
        {{teacher}}
        {{#del}}
            </del>
        {{/del}}
        <span class="js_tooltiptext">{{teacher_forename}} {{teacher_surname}}</span>
    </div>
    <div data-content="Zeit" class="s2 responsive js_tooltip">
        {{hour_label}}
    </div>
    <div data-content="Vertretung" class="s3 responsive js_tooltip">
        {{sub_teacher}}
        <span class="js_tooltiptext">{{sub_teacher_forename}} {{sub_teacher_surname}}</span>
    </div>
    <div data-content="Ort" class="s4 responsive js_tooltip">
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
    <div>
        {{{hint}}}
    </div>
{{/hint}}
{{/data}}
TPL;
    }

    public static function getSumTemplate($dataName)
    {
        $result = <<<TPL
{{#data}}
{{#sum}}
    <div>
        Letzte Änderung: {{{sum}}}
    </div>
{{/sum}}
{{/data}}
TPL;
        return str_replace('sum', $dataName, $result);
    }

    public static function enableCssClasses(&$records)
    {
        foreach ($records as &$row) {
            $row->important = $row->important ? "new" : "";
        }
    }
}
