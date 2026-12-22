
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
    
    $teleports[$firstKey] = $second;
    $teleports[$secondKey] = $first;
}

$solution = findShortestPath($grid, $startPos, $endPos, $teleports, $directions);

echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;


function findShortestPath($grid, $startPos, $endPos, $teleports, $directions)
{
    $queue = [
        [$startPos, 0]
    ];
    
    $visited = [
        $startPos['row'] . ',' . $startPos['col'] => true
    ];
    
    $index = 0;
    
    while ($index < count($queue)) {
        
        [$current, $distance] = $queue[$index++];
        
        if (
            $current['row'] === $endPos['row'] &&
            $current['col'] === $endPos['col']
        ) {
            return $distance;
        }
        
        foreach ($directions as [$dr, $dc]) {
            
            $row = $current['row'] + $dr;
            $col = $current['col'] + $dc;
            
            if (($grid[$row][$col] ?? ' ') !== '.') {
                continue;
            }
            
            $key = $row . ',' . $col;
            
            if (isset($visited[$key])) {
                continue;
            }
            
            $visited[$key] = true;
            
            $queue[] = [
                ['row' => $row, 'col' => $col],
                $distance + 1
            ];
        }
        
        $currentKey = $current['row'] . ',' . $current['col'];
        
        if (isset($teleports[$currentKey])) {
            
            $destination = $teleports[$currentKey];
            
            $key = $destination['row'] . ',' . $destination['col'];
            
            if (!isset($visited[$key])) {
                
                $visited[$key] = true;
                
                $queue[] = [
                    $destination,
                    $distance + 1
                ];
            }
        }
    }
    
    return 0;
}
