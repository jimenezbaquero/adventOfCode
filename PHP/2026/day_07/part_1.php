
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
    if($aux[3] === 'from') {
        $coords = explode(",", $aux[2]);
        $froms[] = [
            'origin' => $aux[4],
            'destiny' => $aux[0],
            'coords' => [
                'row' => intval($coords[0]),
                'column' => intval($coords[1]),
            ]
        ];
    }else if($aux[2] === 'between') {
        $betweens[] = [
            'origin1' => $aux[3],
            'origin2' => $aux[5],
            'destiny' => $aux[0],
        ];
    }else{
        $coords = explode(",", $aux[3]);
        $grid[$aux[0]] = [
            'row' => intval($coords[0]),
            'column' => intval($coords[1]),
        ];
    }
}

while(!isset($grid['SHOVEL'])) {
    foreach($froms as $key => $from) {
        if(isset($grid[$from['origin']])) {
            $grid[$from['destiny']] = [
                'row' => $grid[$from['origin']]['row'] + $from['coords']['row'],
                'column' => $grid[$from['origin']]['column'] + $from['coords']['column'],
            ];
            unset($froms[$key]);
        }
    }
    foreach($betweens as $key => $between) {
        if(isset($grid[$between['origin1']]) && isset($grid[$between['origin2']])) {
            $grid[$between['destiny']] = [
              'row' => ($grid[$between['origin1']]['row'] + $grid[$between['origin2']]['row']) / 2,
              'column' => ($grid[$between['origin1']]['column'] + $grid[$between['origin2']]['column']) / 2,
            ];
            unset($betweens[$key]);
        }
    }
}

$solution = implode(',', $grid['SHOVEL']);

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;