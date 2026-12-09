<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$seed = explode(' ', $data[0])[1];
$passStart = intval(explode(' ', $data[1])[2]) - 1 + 100000000000000;
$passLen = intval(explode(' ', $data[2])[2]);

$seedLength = strlen($seed);
$solution = '';

for ($i = 0; $i < $passLen; $i++) {
    $position = getOriginalPosition($passStart + $i, $seedLength);
    $solution .= $seed[$position];
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

function getOriginalPosition(int $position, int $seedLength): int
{
    while ($position >= $seedLength) {
        $offset = $position - $seedLength;
        
        $count = (int) floor((sqrt(8 * $offset + 1) - 1) / 2) + 1;
        
        $blockStart = $seedLength + intdiv(($count - 1) * $count, 2);
        
        while ($blockStart > $position) {
            $count--;
            $blockStart = $seedLength + intdiv(($count - 1) * $count, 2);
        }
        
        while ($blockStart + $count <= $position) {
            $count++;
            $blockStart = $seedLength + intdiv(($count - 1) * $count, 2);
        }
        
        $position = 2 * $count - 2 - ($position - $blockStart);
    }
    
    return $position;
}