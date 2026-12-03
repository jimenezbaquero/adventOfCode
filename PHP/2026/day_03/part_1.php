<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];

foreach ($data as $row => $columns) {
    foreach (str_split($columns) as $column => $cell) {
        $grid[$row][$column] = $cell;
    }
}

$numRows = count($grid);
$numColumns = count($grid[0]);

for($i = 0; $i < $numRows - 1; $i++) {
    for($j = 0; $j < $numColumns - 1; $j++) {
        if($grid[$i][$j] == '#') {
            $limit = min([$numRows - $i, $numColumns - $j]);
            for($k = 1; $k < $limit; $k++) {
                if($grid[$i + $k][$j] == '#' && $grid[$i][$j + $k] == '#' && $grid[$i + $k][$j + $k] == '#') {
                    $solution++;
                }
            }
        }
    }
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

