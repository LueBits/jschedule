<?php
function renderSortHeader(string $id, string $column, string $title, string $descr = 'Sortiere nach dieser Spalte')
{
    return "<a href='#' onclick=\"tableOrdering('$column','desc','$id');return false;\" class=\"hasPopover\" title='' data-content=\"$descr\" data-placement=\"top\" data-original-title=\"$title\">$title<span class=\"_\"></span></a>";
}

function renderHeader(string $column, string $title)
{
    return "<a href='' title='$title'>$column</a>";
}
