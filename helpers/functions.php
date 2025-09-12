<?php


if (!function_exists('split_by_capitals')) {
    function split_by_capitals(string $value): ?string
    {
        return implode(' ', preg_split('/(?=[A-Z])/', $value, -1, PREG_SPLIT_NO_EMPTY));
    }
}
