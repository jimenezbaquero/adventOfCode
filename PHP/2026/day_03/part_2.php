<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];
$trees = [];

foreach ($data as $row => $columns) {
    foreach (str_split($columns) as $column => $cell) {
        $grid[$row][$column] = $cell;
        if($cell == '#'){
            $trees[] = [$row,$column];
        }
    }
}

$numRows = count($grid);
$numColumns = count($grid[0]);
$numTrees = count($trees);

for($a = 0; $a < $numTrees - 1; $a++) {
    for($b = $a + 1; $b < $numTrees; $b++) {
        $dy = $trees[$b][0] - $trees[$a][0];
        $dx = $trees[$b][1] - $trees[$a][1];
        
        if($dx <= 0 || $dy < 0) {
            continue;
        }
        
        $r1 = $trees[$a][0] - $dx;
        $c1 = $trees[$a][1] + $dy;
        
        $r2 = $trees[$b][0] - $dx;
        $c2 = $trees[$b][1] + $dy;
        
        if(
            $r1 >= 0 && $r1 < $numRows &&
            $c1 >= 0 && $c1 < $numColumns &&
            $r2 >= 0 && $r2 < $numRows &&
            $c2 >= 0 && $c2 < $numColumns &&
            $grid[$r1][$c1] == '#' &&
            $grid[$r2][$c2] == '#'
        ) {
            $solution++;
        }
    }
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

