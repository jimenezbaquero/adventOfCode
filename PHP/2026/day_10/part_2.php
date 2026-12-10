<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 1;
$regions = [];
$robots = [];
$shelters = [];


$region = [];
$row = 0;


foreach ($data as $line) {
    if(trim($line) == '') {
        $regions[] = [
            'region' => $region,
            'robots' => $robots,
            'shelters' => $shelters,
        ];
        $region = [];
        $robots = [];
        $shelters = [];
        $row = 0;
        continue;
    }
    foreach (str_split($line) as $column => $char) {
        if($char == '@'){
            $robots[] =  [$row, $column];
            $region[$row][$column] = '.';
        }else if($char == 'S'){
            $shelters[] =  [$row, $column];
            $region[$row][$column] = '.';
        }else {
            $region[$row][$column] = $char;
        }
    }
    $row++;
}
$regions[] = [
    'region' => $region,
    'robots' => $robots,
    'shelters' => $shelters,
];

foreach ($regions as $region) {
    $movements = calculateSteps($region);
    $solution *= $movements;
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;


function calculateSteps($region) {
    $grid = $region['region'];
    $rows = count($grid);
    $columns = count($grid[0]);
    
    $positions = [];
    $shelters = [];
    
    foreach ($region['robots'] as [$row, $column]) {
        $positions[] = $row * $columns + $column;
    }
    
    foreach ($region['shelters'] as [$row, $column]) {
        $shelters[] = $row * $columns + $column;
    }
    
    if (empty($positions)) {
        return 0;
    }
    
    // Distancias mínimas desde cualquier refugio
    $distances = array_fill(0, $rows * $columns, PHP_INT_MAX);
    $queue = new SplQueue();
    
    foreach ($shelters as $shelter) {
        $distances[$shelter] = 0;
        $queue->enqueue($shelter);
    }
    
    $directions = [
        [-1, 0],
        [1, 0],
        [0, -1],
        [0, 1]
    ];
    
    while (!$queue->isEmpty()) {
        $position = $queue->dequeue();
        
        $row = intdiv($position, $columns);
        $column = $position % $columns;
        
        foreach ($directions as [$dr, $dc]) {
            $newRow = $row + $dr;
            $newColumn = $column + $dc;
            
            if ($newRow < 0 || $newRow >= $rows ||
                $newColumn < 0 || $newColumn >= $columns) {
                continue;
            }
            
            if ($grid[$newRow][$newColumn] == '#') {
                continue;
            }
            
            $newPosition = $newRow * $columns + $newColumn;
            
            if ($distances[$newPosition] != PHP_INT_MAX) {
                continue;
            }
            
            $distances[$newPosition] = $distances[$position] + 1;
            $queue->enqueue($newPosition);
        }
    }
    
    // A*
    $queue = new SplPriorityQueue();
    $queue->setExtractFlags(SplPriorityQueue::EXTR_DATA);
    
    $heuristic = function($positions) use ($distances) {
        $max = 0;
        
        foreach ($positions as $position) {
            $max = max($max, $distances[$position]);
        }
        
        return $max;
    };
    
    $key = implode(',', $positions);
    
    $queue->insert([
        'positions' => $positions,
        'steps' => 0
    ], -$heuristic($positions));
    
    $visited = [$key => 0];
    
    $shelterSet = array_fill_keys($shelters, true);
    
    while (!$queue->isEmpty()) {
        $current = $queue->extract();
        
        $positions = $current['positions'];
        $steps = $current['steps'];
        
        $key = implode(',', $positions);
        
        if ($visited[$key] != $steps) {
            continue;
        }
        
        $goal = true;
        
        foreach ($positions as $position) {
            if (!isset($shelterSet[$position])) {
                $goal = false;
                break;
            }
        }
        
        if ($goal) {
            return $steps;
        }
        
        foreach ($directions as [$dr, $dc]) {
            $nextPositions = moveRobots(
                $grid,
                $positions,
                $dr,
                $dc,
                $rows,
                $columns
            );
            
            if ($nextPositions == $positions) {
                continue;
            }
            
            $nextSteps = $steps + 1;
            $nextKey = implode(',', $nextPositions);
            
            if (isset($visited[$nextKey]) &&
                $visited[$nextKey] <= $nextSteps) {
                continue;
            }
            
            $visited[$nextKey] = $nextSteps;
            
            $priority = $nextSteps + $heuristic($nextPositions);
            
            $queue->insert([
                'positions' => $nextPositions,
                'steps' => $nextSteps
            ], -$priority);
        }
    }
    
    return -1;
}

function moveRobots($grid, $positions, $dr, $dc, $rows, $columns) {
    $nextPositions = [];
    
    foreach ($positions as $position) {
        $row = intdiv($position, $columns);
        $column = $position % $columns;
        
        $newRow = $row + $dr;
        $newColumn = $column + $dc;
        
        if ($newRow < 0 || $newRow >= $rows ||
            $newColumn < 0 || $newColumn >= $columns ||
            $grid[$newRow][$newColumn] == '#') {
            $nextPositions[] = $position;
            continue;
        }
        
        $nextPositions[] = $newRow * $columns + $newColumn;
    }
    
    return $nextPositions;
}

