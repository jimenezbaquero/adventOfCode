<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;

$seed = explode(' ', $data[0])[1];
$passStart = intval(explode(' ', $data[1])[2]);
$passLen = intval(explode(' ', $data[2])[2]);

$count = 1;
while(strlen($seed) < $passStart + $passLen) {
    $aux = substr($seed, $count - 1, $count);
    $seed .= strrev($aux);
    $count++;
}

$solution = substr($seed, $passStart - 1, $passLen);

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;