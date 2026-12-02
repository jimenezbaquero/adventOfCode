<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$ids = [];

$program = $data[0];
$program = str_split($program);

$pattern = 'roygbv';
$colors = str_split($pattern);

$actualPattern = substr($pattern, 1) . $pattern;

while (!empty($program)) {
    $toFind = null;
    $maxDistance = 0;
    foreach ($colors as $color) {
        if(!in_array($color, $program)) {
            continue;
        }
        if (!str_contains($actualPattern, $color)) {
            $actualPattern .= $pattern;
        }
        $aux = strpos($actualPattern, $color);
        if($aux > $maxDistance) {
            $maxDistance = $aux;
            $toFind = $color;
        }
    }
    
    $solution += $maxDistance + 1;
    $actualPattern = substr($actualPattern, $maxDistance + 1);
    $key = array_search($toFind, $program, true);
    unset($program[$key]);
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

