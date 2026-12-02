<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$ids = [];

$program = $data[0];

$pattern = 'roygbv';

$actualPattern = substr($pattern, 1) . $pattern;

while ($program != '') {
    $toFind = substr($program, 0, 1);
    $program = substr($program, 1);
    
    if (!str_contains($actualPattern, $toFind)) {
        $actualPattern .= $pattern;
    }
    
    $pos = strpos($actualPattern, $toFind);
    
    $solution += $pos + 1;
    
    $actualPattern = substr($actualPattern, $pos + 1);
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

