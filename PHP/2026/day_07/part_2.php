<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];
$froms = [];
$betweens = [];

foreach ($data as $line) {
    $aux = explode(" ", $line);
    if ($aux[3] === 'from') {
        $coords = explode(",", $aux[2]);
        $froms[] = [
            'origin' => $aux[4],
            'destiny' => $aux[0],
            'coords' => [
                'row' => intval($coords[0]),
                'column' => intval($coords[1]),
            ]
        ];
    } else if ($aux[2] === 'between') {
        $betweens[] = [
            'origin1' => $aux[3],
            'origin2' => $aux[5],
            'destiny' => $aux[0],
        ];
    } else {
        $coords = explode(",", $aux[3]);
        $grid[$aux[0]] = [
            'row' => intval($coords[0]),
            'column' => intval($coords[1]),
        ];
    }
}
$changes = true;

while (!isset($grid['X']) && $changes) {
    $changes = false;
    foreach ($froms as $key => $from) {
        if (isset($grid[$from['origin']]) && !isset($grid[$from['destiny']])) {
            $grid[$from['destiny']] = [
                'row' => $grid[$from['origin']]['row'] + $from['coords']['row'],
                'column' => $grid[$from['origin']]['column'] + $from['coords']['column'],
            ];
            unset($froms[$key]);
            $changes = true;
        } else if (isset($grid[$from['destiny']]) && !isset($grid[$from['origin']])) {
            $grid[$from['origin']] = [
                'row' => $grid[$from['destiny']]['row'] - $from['coords']['row'],
                'column' => $grid[$from['destiny']]['column'] - $from['coords']['column'],
            ];
            unset($froms[$key]);
            $changes = true;
        }
    }
    foreach ($betweens as $key => $between) {
        if (isset($grid[$between['origin1']]) && isset($grid[$between['origin2']]) && !isset($grid[$between['destiny']])) {
            $grid[$between['destiny']] = [
                'row' => ($grid[$between['origin1']]['row'] + $grid[$between['origin2']]['row']) / 2,
                'column' => ($grid[$between['origin1']]['column'] + $grid[$between['origin2']]['column']) / 2,
            ];
            unset($betweens[$key]);
            $changes = true;
        } else if (isset($grid[$between['origin1']]) && isset($grid[$between['destiny']]) && !isset($grid[$between['origin2']])) {
            $grid[$between['origin2']] = [
                'row' => $grid[$between['origin1']]['row'] + ($grid[$between['destiny']]['row'] - $grid[$between['origin1']]['row']) * 2,
                'column' => $grid[$between['origin1']]['column'] + ($grid[$between['destiny']]['column'] - $grid[$between['origin1']]['column']) * 2,
            ];
            unset($betweens[$key]);
            $changes = true;
        } else if (isset($grid[$between['origin2']]) && isset($grid[$between['destiny']]) && !isset($grid[$between['origin1']])) {
            $grid[$between['origin1']] = [
                'row' => $grid[$between['origin2']]['row'] - ($grid[$between['origin2']]['row'] - $grid[$between['destiny']]['row']) * 2,
                'column' => $grid[$between['origin2']]['column'] - ($grid[$between['origin2']]['column'] - $grid[$between['destiny']]['column']) * 2,
            ];
            unset($betweens[$key]);
            $changes = true;
        }
    }
}

echo 'Quedan ' . count($froms) . ' froms y ' . count($betweens) . ' betwenns' . PHP_EOL;

$indexes = [];
$index = 0;

foreach ($froms as $from) {
    foreach ([$from['origin'], $from['destiny']] as $point) {
        if (!isset($indexes[$point]) && !isset($grid[$point])) {
            $indexes[$point] = $index++;
        }
    }
}

foreach ($betweens as $between) {
    foreach ([$between['origin1'], $between['origin2'], $between['destiny']] as $point) {
        if (!isset($indexes[$point]) && !isset($grid[$point])) {
            $indexes[$point] = $index++;
        }
    }
}

$equationsRow = [];
$equationsColumn = [];

foreach ($froms as $from) {
    $equationRow = array_fill(0, count($indexes) + 1, 0);
    $equationColumn = array_fill(0, count($indexes) + 1, 0);
    
    foreach (['row', 'column'] as $coordinate) {
        $equation = &$equationRow;
        if ($coordinate === 'column') {
            $equation = &$equationColumn;
        }
        
        $equation[count($indexes)] = $from['coords'][$coordinate];
        
        if (isset($indexes[$from['destiny']])) {
            $equation[$indexes[$from['destiny']]] += 1;
        } else {
            $equation[count($indexes)] -= $grid[$from['destiny']][$coordinate];
        }
        
        if (isset($indexes[$from['origin']])) {
            $equation[$indexes[$from['origin']]] -= 1;
        } else {
            $equation[count($indexes)] += $grid[$from['origin']][$coordinate];
        }
    }
    
    unset($equation);
    
    $equationsRow[] = $equationRow;
    $equationsColumn[] = $equationColumn;
}

foreach ($betweens as $between) {
    $equationRow = array_fill(0, count($indexes) + 1, 0);
    $equationColumn = array_fill(0, count($indexes) + 1, 0);
    
    foreach (['row', 'column'] as $coordinate) {
        $equation = &$equationRow;
        if ($coordinate === 'column') {
            $equation = &$equationColumn;
        }
        
        if (isset($indexes[$between['destiny']])) {
            $equation[$indexes[$between['destiny']]] += 2;
        } else {
            $equation[count($indexes)] -= 2 * $grid[$between['destiny']][$coordinate];
        }
        
        foreach (['origin1', 'origin2'] as $origin) {
            $point = $between[$origin];
            
            if (isset($indexes[$point])) {
                $equation[$indexes[$point]] -= 1;
            } else {
                $equation[count($indexes)] += $grid[$point][$coordinate];
            }
        }
    }
    
    unset($equation);
    
    $equationsRow[] = $equationRow;
    $equationsColumn[] = $equationColumn;
}

echo 'Calculando soluciones'.PHP_EOL;

$resultRow = gaussJordan($equationsRow, count($indexes));
$resultColumn = gaussJordan($equationsColumn, count($indexes));

$xIndex = $indexes['X'];

$xRow = $resultRow['matrix'][$resultRow['pivots'][$xIndex]][count($indexes)];
$xColumn = $resultColumn['matrix'][$resultColumn['pivots'][$xIndex]][count($indexes)];

$solution = "$xRow,$xColumn";

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;