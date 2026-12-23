<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;

$grid = [];
$phases = [];

foreach ($data as $row => $line) {
    foreach (str_split($line) as $col => $char) {
        $grid[$row][$col] = $char;
    }
}

$phases[makePhase($grid)] = true;

while(true){
    $newGrid = [];
    foreach ($grid as $row => $rowData) {
        foreach ($rowData as $col => $cell) {
            $bugs = countBugs($row, $col, $grid);
            $newGrid[$row][$col] = $cell;
            switch ($grid[$row][$col]) {
                case '.':
                    if($bugs == 1 || $bugs == 2){
                        $newGrid[$row][$col] = '#';
                    }
                    break;
                case '#':
                    if($bugs != 1){
                        $newGrid[$row][$col] = '.';
                    }
                    break;
            }
        }
    }
    $aux = makePhase($newGrid);
    if(isset($phases[$aux])){
        $solution = calculateRating($aux);
        break;
    }else{
        $phases[$aux] = true;
    }
    $grid = $newGrid;
}

echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;

function countBugs($row, $col, $grid){
    $movements = [ -1, 0, 1 ];
    $bugs = 0;

    foreach ($movements as $movY => $movementY) {
        foreach($movements as $movX => $movementX){
            if((abs($movementX) == abs($movementY)) || !isset($grid[$row + $movementY][$col + $movementX])){
                continue;
            }

           if ($grid[$row + $movementY][$col + $movementX] == '#') {
                $bugs++;
            }
        }
    }
    return $bugs;
}

function makePhase($grid){
    $phases = [];
    foreach ($grid as $row => $rowData) {
        $phases[] = implode(',',$rowData);
    }
    return implode(',',$phases);
}

function calculateRating($phase){
    $rating = 0;
    $aux = 0;

    foreach (explode(',',$phase) as $pos => $char) {
        if($char != '#'){
            continue;
        }

        $aux += 2**($pos);
    }
    return $aux;
}
