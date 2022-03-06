<?php
function renderSortHeader(string $id, string $column, string $title, string $descr = 'Sortiere nach dieser Spalte')
{
    return "<a href='#' onclick=\"tableOrdering('$column','desc','$id');return false;\" class=\"hasPopover\" title='' data-content=\"$descr\" data-placement=\"top\" data-original-title=\"$title\">$title<span class=\"icon-arrow-down-3\"></span></a>";
}
