<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];
$startPos = null;
$points = [];

foreach ($data as $row => $line) {
    foreach (str_split($line) as $col => $char) {
        
        $grid[$row][$col] = $char;
        
        if ($char === '@') {
            $startPos = ['row' => $row, 'col' => $col];
        }
        
        if ($char >= 'a' && $char <= 'z') {
            $points[$char] = [
                'row' => $row,
                'col' => $col
            ];
        }
    }
}

$allKeys = array_keys($points);

$grid[$startPos['row'] - 1][$startPos['col'] - 1] = '@';
$grid[$startPos['row'] - 1][$startPos['col'] + 1] = '@';
$grid[$startPos['row'] + 1][$startPos['col'] - 1] = '@';
$grid[$startPos['row'] + 1][$startPos['col'] + 1] = '@';

$grid[$startPos['row']][$startPos['col']] = '#';
$grid[$startPos['row'] - 1][$startPos['col']] = '#';
$grid[$startPos['row'] + 1][$startPos['col']] = '#';
$grid[$startPos['row']][$startPos['col'] - 1] = '#';
$grid[$startPos['row']][$startPos['col'] + 1] = '#';

$startPositions = [
    [
        'row' => $startPos['row'] - 1,
        'col' => $startPos['col'] - 1
    ],
    [
        'row' => $startPos['row'] - 1,
        'col' => $startPos['col'] + 1
    ],
    [
        'row' => $startPos['row'] + 1,
        'col' => $startPos['col'] - 1
    ],
    [
        'row' => $startPos['row'] + 1,
        'col' => $startPos['col'] + 1
    ]
];

foreach ($startPositions as $index => $position) {
    $points['@' . $index] = $position;
}

$graph = buildGraph($grid, $points);

$solution = findShortestPath($graph, $allKeys);

echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;


function buildGraph($grid, $points)
{
    $directions = [
        ['row' => -1, 'col' => 0],
        ['row' => 1, 'col' => 0],
        ['row' => 0, 'col' => 1],
        ['row' => 0, 'col' => -1]
    ];
    
    $graph = [];
    
    foreach ($points as $origin => $position) {
        
        $queue = [
            [$position, 0, []]
        ];
        
        $index = 0;
        $visited = [];
        
        $visited[$position['row'] . ',' . $position['col']] = [
            ['distance' => 0, 'doors' => []]
        ];
        
        while ($index < count($queue)) {
            
            [$current, $distance, $doors] = $queue[$index++];
            
            foreach ($directions as $direction) {
                
                $row = $current['row'] + $direction['row'];
                $col = $current['col'] + $direction['col'];
                
                if (!isset($grid[$row][$col]) || $grid[$row][$col] === '#') {
                    continue;
                }
                
                $tile = $grid[$row][$col];
                $auxDoors = $doors;
                
                if ($tile >= 'A' && $tile <= 'Z') {
                    if (!in_array($tile, $auxDoors)) {
                        $auxDoors[] = $tile;
                        sort($auxDoors);
                    }
                }
                
                $newDistance = $distance + 1;
                $positionKey = $row . ',' . $col;
                
                $label = [
                    'distance' => $newDistance,
                    'doors' => $auxDoors
                ];
                
                if (!addLabel($visited[$positionKey], $label)) {
                    continue;
                }
                
                if ($tile >= 'a' && $tile <= 'z' && $tile !== $origin) {
                    
                    $graph[$origin][$tile][] = $label;
                    
                    continue;
                }
                
                $queue[] = [
                    ['row' => $row, 'col' => $col],
                    $newDistance,
                    $auxDoors
                ];
            }
        }
    }
    
    return $graph;
}


function addLabel(&$labels, $candidate)
{
    foreach ($labels ?? [] as $label) {
        
        if (
            $label['distance'] <= $candidate['distance'] &&
            empty(array_diff($label['doors'], $candidate['doors']))
        ) {
            return false;
        }
    }
    
    $labels = array_values(array_filter(
        $labels ?? [],
        function ($label) use ($candidate) {
            return !(
                $candidate['distance'] <= $label['distance'] &&
                empty(array_diff($candidate['doors'], $label['doors']))
            );
        }
    ));
    
    $labels[] = $candidate;
    
    return true;
}


function findShortestPath($graph, $allKeys)
{
    $allKeysMask = 0;
    
    foreach ($allKeys as $key) {
        $allKeysMask |= 1 << (ord($key) - ord('a'));
    }
    
    $startPositions = ['@0', '@1', '@2', '@3'];
    
    $queue = new SplPriorityQueue();
    $queue->setExtractFlags(SplPriorityQueue::EXTR_DATA);
    
    $queue->insert(
        [$startPositions, 0, 0],
        0
    );
    
    $visited = [
        implode(',', $startPositions) . '-0' => 0
    ];
    
    while (!$queue->isEmpty()) {
        
        [$positions, $keys, $distance] = $queue->extract();
        $stateKey = implode(',', $positions) . '-' . $keys;
        
        if ($distance > $visited[$stateKey]) {
            continue;
        }
        
        if ($keys === $allKeysMask) {
            return $distance;
        }
        
        foreach ($positions as $robot => $position) {
            
            foreach ($graph[$position] ?? [] as $target => $routes) {
                
                $targetMask = 1 << (ord($target) - ord('a'));
                
                foreach ($routes as $route) {
                    $requiredMask = 0;
                    foreach ($route['doors'] as $door) {
                        $requiredMask |= 1 << (ord(strtolower($door)) - ord('a'));
                    }
                    
                    if (($requiredMask & $keys) !== $requiredMask) {
                        continue;
                    }
                    
                    $auxPositions = $positions;
                    $auxPositions[$robot] = $target;
                    $auxKeys = $keys | $targetMask;
                    $newDistance = $distance + $route['distance'];
                    $newStateKey = implode(',', $auxPositions) . '-' . $auxKeys;
                    
                    if (isset($visited[$newStateKey]) && $visited[$newStateKey] <= $newDistance){
                        continue;
                    }
                    
                    $visited[$newStateKey] = $newDistance;
                    
                    $queue->insert(
                        [$auxPositions, $auxKeys, $newDistance],
                        -$newDistance
                    );
                }
            }
        }
    }
    
    return 0;
}
