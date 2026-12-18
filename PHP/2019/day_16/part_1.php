<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = '';
$phases = 100;

$code = str_split($data[0]);
$size = count($code);


$pattern = [0, 1, 0, -1];
$patterns = [];
for($j = 0; $j < $size; $j++) {
    $newPattern = [];
    $pos = 0;
    $index = 0;
    while ($pos <= $size) {
        for ($i = 0; $i <= $j; $i++) {
            $newPattern[] = $pattern[$index];
            $pos++;
            if($pos > $size) {
                break;
            }
        }
        $index = ($index + 1) % 4;
    }
    array_shift($newPattern);

    $patterns[$j] = $newPattern;
}

$phase = 1;

while($phase <= $phases) {
    $newCode = [];
    for ($i = 0; $i < $size; $i++) {
        $aux = 0;
        for ($j = $i; $j < $size; $j++) {
            $aux += intval($code[$j]) * intval($patterns[$i][$j]);
        }
        $newCode[] = abs($aux % 10);
    }
    $code = $newCode;
    $phase++;
}


for($i = 0; $i < 8; $i++) {
    $solution .= $code[$i];
}


echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

