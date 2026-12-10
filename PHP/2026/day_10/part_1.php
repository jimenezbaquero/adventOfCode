<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 1;
$regions = [];

$region = [];
$row = 0;

foreach ($data as $line) {
    if(trim($line) == '') {
        $regions[] = transpose($region);
        $region = [];
        $row = 0;
        continue;
    }
    foreach (str_split($line) as $column => $char) {
        $region[$row][$column] = $char;
    }
    $row++;
}
$regions[] = transpose($region);
$areas = [];
$separated = [];
foreach ($regions as $region) {
    $area = [];
    $column = 0;
    foreach ($region as $rows) {
        $area[$column] = $rows;
        if($column == 0){
            $column ++;
            continue;
        }
        $end = true;
        foreach ($rows as $row => $char) {
            if($char != '#'){
                $end = false;
                break;
            }
        }
        if($end){
            $areas[] = transpose($area);
            $area = [];
            $column = 0;
            $area[$column] = $rows;
        }
        $column ++;
    }
    $separated[] = $areas;
    $areas = [];
}

foreach ($separated as $region) {
    $movements = 0;
    foreach ($region as $area) {
        $movements += calculateSteps($area);
    }
    $solution *= $movements;
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;


function calculateSteps($area) {
    $rows = count($area);
    $columns = count($area[0]);
    
    $start = null;
    
    foreach ($area as $row => $line) {
        foreach ($line as $column => $char) {
            if ($char == '@') {
                $start = [$row, $column];
                break 2;
            }
        }
    }
    
    $queue = new SplQueue();
    $queue->enqueue([$start[0], $start[1], 0]);
    
    $visited = [];
    $visited[$start[0]][$start[1]] = true;
    
    $directions = [
        [-1, 0],
        [1, 0],
        [0, -1],
        [0, 1]
    ];
    
    while (!$queue->isEmpty()) {
        [$row, $column, $steps] = $queue->dequeue();
        
        if ($area[$row][$column] == 'S') {
            return $steps;
        }
        
        foreach ($directions as [$dr, $dc]) {
            $newRow = $row + $dr;
            $newColumn = $column + $dc;
            
            if ($newRow < 0 || $newRow >= $rows ||
                $newColumn < 0 || $newColumn >= $columns) {
                continue;
            }
            
            if ($area[$newRow][$newColumn] == '#') {
                continue;
            }
            
            if (isset($visited[$newRow][$newColumn])) {
                continue;
            }
            
            $visited[$newRow][$newColumn] = true;
            
            $queue->enqueue([
                $newRow,
                $newColumn,
                $steps + 1
            ]);
        }
    }
    
    return 0;
}
