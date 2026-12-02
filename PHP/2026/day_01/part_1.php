<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 1;
$ids = [];

foreach ($data as $line) {
    if(!isset($ids[$line])) {
        $ids[$line] = 1;
    }else{
        $ids[$line]++;
    }
}

arsort($ids);

$keys = array_keys($ids);

for ($i = 0; $i < 3; $i++) {
    $solution *= array_shift($keys);
}


echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

