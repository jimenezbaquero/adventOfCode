<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$grid = [];
$portals = [];
$startPos = null;
$endPos = null;

$height = count($data);
$width = max(array_map('strlen', $data));

foreach ($data as $row => $line) {
    $line = str_pad($line, $width, ' ');
    
    foreach (str_split($line) as $col => $char) {
        $grid[$row][$col] = $char;
    }
}

$directions = [
    [-1, 0],
    [1, 0],
    [0, -1],
    [0, 1]
];

$minRow = PHP_INT_MAX;
$maxRow = 0;
$minCol = PHP_INT_MAX;
$maxCol = 0;

foreach ($grid as $row => $line) {
    foreach ($line as $col => $char) {
        
        if ($char === '.') {
            $minRow = min($minRow, $row);
            $maxRow = max($maxRow, $row);
            $minCol = min($minCol, $col);
            $maxCol = max($maxCol, $col);
        }
    }
}

foreach ($grid as $row => $line) {
    foreach ($line as $col => $char) {
        
        if ($char !== '.') {
            continue;
        }
        
        foreach ($directions as [$dr, $dc]) {
            
            $r1 = $row + $dr;
            $c1 = $col + $dc;
            
            $r2 = $row + 2 * $dr;
            $c2 = $col + 2 * $dc;
            
            $char1 = $grid[$r1][$c1] ?? ' ';
            $char2 = $grid[$r2][$c2] ?? ' ';
            
            if (
                $char1 >= 'A' && $char1 <= 'Z' &&
                $char2 >= 'A' && $char2 <= 'Z'
            ) {
                
                if ($dr < 0 || $dc < 0) {
                    $name = $char2 . $char1;
                } else {
                    $name = $char1 . $char2;
                }
                
                $portals[$name][] = [
                    'row' => $row,
                    'col' => $col
                ];
            }
        }
    }
}

$startPos = $portals['AA'][0];
$endPos = $portals['ZZ'][0];

$teleports = [];

foreach ($portals as $name => $positions) {
    
    if ($name === 'AA' || $name === 'ZZ') {
        continue;
    }
    
    $first = $positions[0];
    $second = $positions[1];
    
    $firstKey = $first['row'] . ',' . $first['col'];
    $secondKey = $second['row'] . ',' . $second['col'];
    
    $firstOuter = (
        $first['row'] === $minRow ||
        $first['row'] === $maxRow ||
        $first['col'] === $minCol ||
        $first['col'] === $maxCol
    );
    
    $secondOuter = (
        $second['row'] === $minRow ||
        $second['row'] === $maxRow ||
        $second['col'] === $minCol ||
        $second['col'] === $maxCol
    );
    
    $teleports[$firstKey] = [
        'position' => $second,
        'levelChange' => $firstOuter ? -1 : 1
    ];
    
    $teleports[$secondKey] = [
        'position' => $first,
        'levelChange' => $secondOuter ? -1 : 1
    ];
}

$solution = findShortestPath(
    $grid,
    $startPos,
    $endPos,
    $teleports,
    $directions
);

echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;


function findShortestPath($grid, $startPos, $endPos, $teleports, $directions)
{
    $queue = [
        [$startPos, 0, 0]
    ];
    
    $visited = [
        $startPos['row'] . ',' . $startPos['col'] . ',0' => true
    ];
    
    $index = 0;
    
    $startKey = $startPos['row'] . ',' . $startPos['col'];
    $endKey = $endPos['row'] . ',' . $endPos['col'];
    
    while ($index < count($queue)) {
        
        [$current, $level, $distance] = $queue[$index++];
        
        $currentKey = $current['row'] . ',' . $current['col'];
        
        if ($currentKey === $endKey && $level === 0) {
            return $distance;
        }
        
        foreach ($directions as [$dr, $dc]) {
            
            $row = $current['row'] + $dr;
            $col = $current['col'] + $dc;
            
            if (($grid[$row][$col] ?? ' ') !== '.') {
                continue;
            }
            
            $key = $row . ',' . $col;
            
            if ($level > 0 && ($key === $startKey || $key === $endKey)) {
                continue;
            }
            
            $stateKey = $key . ',' . $level;
            
            if (isset($visited[$stateKey])) {
                continue;
            }
            
            $visited[$stateKey] = true;
            
            $queue[] = [
                ['row' => $row, 'col' => $col],
                $level,
                $distance + 1
            ];
        }
        
        if (isset($teleports[$currentKey])) {
            
            $teleport = $teleports[$currentKey];
            
            $newLevel = $level + $teleport['levelChange'];
            
            if ($newLevel < 0) {
                continue;
            }
            
            $destination = $teleport['position'];
            
            $key = $destination['row'] . ',' . $destination['col'];
            
            $stateKey = $key . ',' . $newLevel;
            
            if (isset($visited[$stateKey])) {
                continue;
            }
            
            $visited[$stateKey] = true;
            
            $queue[] = [
                $destination,
                $newLevel,
                $distance + 1
            ];
        }
    }
    
    return 0;
}
