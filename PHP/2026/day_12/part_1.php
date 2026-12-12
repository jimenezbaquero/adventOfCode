<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$rooms = [];
$isRecursive = false;
$isMundane = false;
$recursive = [];
$mundane = [];
$row = 0;
$name = null;

foreach ($data as $line) {
    if(str_starts_with($line, 'Room')) {
        if(!is_null($name)) {
            $rooms[$name] = [
                'recursive' => $recursive,
                'mundane' => $mundane
            ];
        }
        
        $isRecursive = false;
        $isMundane = false;
        $recursive = [];
        $mundane = [];
        $row = 0;
        $name = str_replace(['Room "','":'], '', $line);
        continue;
    }
    
    if(empty($line)){
        if(!$isRecursive) {
            $isRecursive = true;
        }else{
            if(!$isMundane) {
                $isRecursive = false;
                $isMundane = true;
                $row = 0;
            }else{
                $isMundane = false;
                $isRecursive = false;
            }
        }
        continue;
    }
    
    foreach (str_split($line) as $column => $char) {
        if($isRecursive){
            $recursive[$row][$column] = $char;
        }else if($isMundane){
            $mundane[$row][$column] = $char;
        }
    }
    $row++;
}

$rooms[$name] = [
    'recursive' => $recursive,
    'mundane' => $mundane,
];

$directions = ['N', 'S', 'E', 'W'];

foreach ($rooms as $name => $room) {
    $rooms[$name]['distances'] = calculateMundaneDistances($room);
}

$previousDistances = [];

foreach ($rooms as $name => $room) {
    $previousDistances[$name] = $room['distances'];
}

$levels = 9;

for($level = 1; $level <= $levels; $level++) {
    
    $newDistances = [];
    
    foreach ($rooms as $name => $room) {
        $newDistances[$name] = calculateRecursiveDistances(
            $room['recursive'],
            $previousDistances
        );
    }
    
    $previousDistances = $newDistances;
}

$solution = $previousDistances['T']['W']['E'];

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

function calculateMundaneDistances($room){
    $directions = ['N', 'S', 'E', 'W'];
    $distances = [];
    
    foreach($directions as $direction1) {
        
        foreach($directions as $direction2) {
            if($direction1 == $direction2) {
                $distances[$direction1][$direction2] = 0;
                continue;
            }
            
            $distances[$direction1][$direction2] = calculateDistance(
                $room,
                $direction1,
                $direction2
            );
        }
    }
    return $distances;
}


function calculateDistance($room, $direction1, $direction2){
    
    $len = count($room['mundane']);
    $center = intdiv($len, 2);
    
    $doors = [
        'N' => [0, $center],
        'S' => [$len - 1, $center],
        'E' => [$center, $len - 1],
        'W' => [$center, 0]
    ];
    
    $start = $doors[$direction1];
    $end = $doors[$direction2];
    
    $queue = [[$start[0], $start[1], 0]];
    
    $visited = [
        $start[0].'-'.$start[1] => true
    ];
    
    $index = 0;
    
    $moves = [
        [-1, 0],
        [1, 0],
        [0, -1],
        [0, 1]
    ];
    
    while(isset($queue[$index])){
        
        [$row, $column, $distance] = $queue[$index++];
        
        if($row == $end[0] && $column == $end[1]){
            return $distance;
        }
        
        foreach($moves as [$moveRow, $moveColumn]){
            
            $newRow = $row + $moveRow;
            $newColumn = $column + $moveColumn;
            
            $key = $newRow.'-'.$newColumn;
            
            if(
                $newRow < 0 ||
                $newRow >= $len ||
                $newColumn < 0 ||
                $newColumn >= $len ||
                $room['mundane'][$newRow][$newColumn] == '#' ||
                isset($visited[$key])
            ){
                continue;
            }
            
            $visited[$key] = true;
            
            $queue[] = [
                $newRow,
                $newColumn,
                $distance + 1
            ];
        }
    }
    
    return null;
}

function calculateRecursiveDistances($grid, $previousDistances){
    
    $len = count($grid);
    $center = intdiv($len, 2);
    
    $doors = [
        'N' => [0, $center],
        'S' => [$len - 1, $center],
        'E' => [$center, $len - 1],
        'W' => [$center, 0]
    ];
    
    $moves = [
        'N' => [-1, 0, 'S'],
        'S' => [1, 0, 'N'],
        'E' => [0, 1, 'W'],
        'W' => [0, -1, 'E']
    ];
    
    $directions = ['N', 'S', 'E', 'W'];
    
    $distances = [];
    
    foreach($directions as $direction1){
        
        foreach($directions as $direction2){
            
            $distances[$direction1][$direction2] =
                $direction1 == $direction2 ? 0 : null;
        }
    }
    
    foreach($directions as $startDirection){
        
        $start = $doors[$startDirection];
        
        $queue = new SplPriorityQueue();
        $queue->setExtractFlags(SplPriorityQueue::EXTR_DATA);
        
        $queue->insert(
            [$start[0], $start[1], $startDirection, 0],
            0
        );
        
        $visited = [];
        
        while(!$queue->isEmpty()){
            
            [$row, $column, $entryDirection, $distance] =
                $queue->extract();
            
            $key = $row.'-'.$column.'-'.$entryDirection;
            
            if(isset($visited[$key])) {
                continue;
            }
            
            $visited[$key] = true;
            
            $roomType = $grid[$row][$column];
            
            if(!isset($previousDistances[$roomType])) {
                continue;
            }
            
            $roomDistances = $previousDistances[$roomType];
            
            foreach($directions as $exitDirection){
                
                $insideDistance =
                    $roomDistances[$entryDirection][$exitDirection] ?? null;
                
                if($insideDistance === null) {
                    continue;
                }
                
                $newDistance = $distance + $insideDistance;
                
                if($row == $doors[$exitDirection][0] &&
                    $column == $doors[$exitDirection][1] &&
                    $exitDirection != $startDirection){
                    if($distances[$startDirection][$exitDirection] === null ||
                        $newDistance < $distances[$startDirection][$exitDirection]){
                        $distances[$startDirection][$exitDirection] = $newDistance;
                    }
                }
                
                [$moveRow, $moveColumn, $nextEntry] =
                    $moves[$exitDirection];
                
                $newRow = $row + $moveRow;
                $newColumn = $column + $moveColumn;
                
                if(
                    $newRow < 0 ||
                    $newRow >= $len ||
                    $newColumn < 0 ||
                    $newColumn >= $len
                ){
                    continue;
                }
                
                $nextDistance = $newDistance + 1;
                
                $nextKey = $newRow.'-'.$newColumn.'-'.$nextEntry;
                
                if(isset($visited[$nextKey])) {
                    continue;
                }
                
                $queue->insert(
                    [
                        $newRow,
                        $newColumn,
                        $nextEntry,
                        $nextDistance
                    ],
                    -$nextDistance
                );
            }
        }
    }
    
    foreach($directions as $direction1){
        foreach($directions as $direction2){
            if($distances[$direction1][$direction2] === null &&
                $distances[$direction2][$direction1] !== null){
                $distances[$direction1][$direction2] = $distances[$direction2][$direction1];
            }
        }
    }
    
    return $distances;
}
