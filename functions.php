<?php
// bt4/functions.php - array helpers
function parseInputArray($input) {
    // Accept numbers separated by comma/space/semicolon
    $input = trim($input);
    if ($input === '') {
        return [];
    }
    $input = str_replace([';', '\n', '\r'], [',', ',', ','], $input);
    $parts = preg_split('/[\s,]+/', $input);
    $arr = [];
    foreach ($parts as $p) {
        if ($p === '') continue;
        $arr[] = floatval($p);
    }
    return $arr;
}
function arr_max($arr) {
    if (empty($arr)) return null;
    $m = $arr[0];
    foreach ($arr as $v) { if ($v > $m) $m = $v; }
    return $m;
}
function arr_min($arr) {
    if (empty($arr)) return null;
    $m = $arr[0];
    foreach ($arr as $v) { if ($v < $m) $m = $v; }
    return $m;
}
function arr_sum2($arr) {
    $s = 0; foreach ($arr as $v) $s += $v; return $s;
}
function arr_contains($arr, $x) {
    foreach ($arr as $v) { if ($v == $x) return true; } return false;
}
function arr_sort_asc($arr) {
    // Simple bubble sort to show algorithm (can use sort($arr) in real use)
    $n = count($arr);
    for ($i = 0; $i < $n-1; $i++) {
        for ($j = 0; $j < $n-1-$i; $j++) {
            if ($arr[$j] > $arr[$j+1]) {
                $tmp = $arr[$j]; $arr[$j] = $arr[$j+1]; $arr[$j+1] = $tmp;
            }
        }
    }
    return $arr;
}
function join_array($arr) {
    return implode(', ', array_map(function($v){
        if (floor($v) == $v) return (string)intval($v);
        return (string)$v;
    }, $arr));
}
