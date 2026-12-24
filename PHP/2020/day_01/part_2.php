<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$numbers = [];

foreach ($data as $line) {
    $numbers[intval($line)] = true;
}

foreach ($numbers as $number => $valid) {
    if (!$valid) {
        continue;
    }
    foreach($numbers as $number2 => $valid2) {
        if ($number == $number2 || !$valid2) {
            continue;
        }
        if(isset($numbers[2020 - $number - $number2] )) {
            $solution = $number * $number2 * (2020 - $number - $number2);
            break 2;
        }
    }
    $numbers[$number] = false;
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

