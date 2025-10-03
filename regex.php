<?php

$text = 'string|min:3|max:4|between:3,4';

preg_match_all("/(?<rule>[a-z]+)\:?(?<options>[^|]*)/u", $text, $matches);

$rules = $matches['rule'];
$options = $matches['options'];

$fArr = [];
$i = 0;
foreach ($rules as $value) {
    $fArr[$value] = $options[$i];
    $i++;
}
