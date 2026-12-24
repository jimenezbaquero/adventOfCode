<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$numbers = [];

foreach ($data as $line) {
   $numbers[intval($line)] = intval($line);
}

foreach($numbers as $number) {
    if($number != (2020 - $number) && isset($numbers[2020 - $number])) {
        $solution = $number * (2020 - $number);
        break;
    }
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

