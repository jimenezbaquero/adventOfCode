<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$originalProgram = array_map(function ($v) {
    return intval($v);
}, explode(",", $data[0]));

$originalPos = 0;
$originalBase = 0;
$solution = 0;
$cont = 0;
$grids[0][0] = '.';
$origin = '0,0';
$end = null;
$pendings[$origin] = [
    'col' => 0,
    'row' => 0,
    'program' => $originalProgram,
    'base' => $originalBase,
    'pos' => $originalPos,
];
$process = [];
$inputs = [
    'N' => 1,
    'S' => 2,
    'E' => 4,
    'W' => 3
];
$directions = [
    'N' => [
        'col' => 0,
        'row' => -1
    ],
    'S' => [
        'col' => 0,
        'row' => 1
    ],
    'E' => [
        'col' => 1,
        'row' => 0
    ],
    'W' => [
        'col' => -1,
        'row' => 0
    ],
];

while (!empty($pendings)) {
    $aux = array_keys($pendings);
    $aux = end($aux);
    $process[$aux] = true;
    $cell = $pendings[$aux];
    unset($pendings[$aux]);
    foreach ($directions as $direction => $vector) {
        if (!isset($grids[$cell['col'] + $vector['col']][$cell['row'] + $vector['row']])) {
            $aux = $cell['col'] + $vector['col'].','.$cell['row'] + $vector['row'];
            $program = $cell['program'];
            $pos = $cell['pos'];
            $base = $cell['base'];
            $partial = true;
            
            $result = executeProgram($program, $pos, $base, $inputs[$direction], $partial);
            
            if ($result['error']) {
                echo 'Se ha producido un error' . PHP_EOL;
                break 2;
            }
            if ($result['finish']) {
                echo 'Se ha terminado el procesado' . PHP_EOL;
                break 2;
            } else {
                switch ($result['output']) {
                    case 0:
                        $insert = '#';
                        break;
                    case 1:
                        $insert = '.';
                        if (!isset($process[$aux])) {
                            $pendings[$aux] = [
                                'col' => $cell['col'] + $vector['col'],
                                'row' => $cell['row'] + $vector['row'],
                                'program' => $program,
                                'pos' => $pos,
                                'base' => $base,
                            ];
                        }
                        break;
                    case 2:
                        $insert = 'O';
                        $end = $aux;
                        if (!isset($process[$end])) {
                            $pendings[$end] = [
                                'col' => $cell['col'] + $vector['col'],
                                'row' => $cell['row'] + $vector['row'],
                                'program' => $program,
                                'pos' => $pos,
                                'base' => $base,
                            ];
                        }
                        break;
                    default:
                        echo 'Se ha producido un error' . PHP_EOL;
                        break 3;
                }
                
                $grids[$cell['col'] + $vector['col']][$cell['row'] + $vector['row']] = $insert;
                
            }
        }
    }
}

$queue = [
    [
        'position' => $origin,
        'distance' => 0
    ]
];

$visited = [$origin => true];
$index = 0;

while (isset($queue[$index])) {
    $current = $queue[$index++];
    
    if ($current['position'] === $end) {
        $solution = $current['distance'];
        break;
    }
    
    [$col, $row] = explode(',', $current['position']);
    
    foreach ($directions as $vector) {
        $nextCol = $col + $vector['col'];
        $nextRow = $row + $vector['row'];
        $nextPosition = $nextCol . ',' . $nextRow;
        
        if (
            isset($visited[$nextPosition]) ||
            !isset($grids[$nextCol][$nextRow]) ||
            $grids[$nextCol][$nextRow] === '#'
        ) {
            continue;
        }
        
        $visited[$nextPosition] = true;
        
        $queue[] = [
            'position' => $nextPosition,
            'distance' => $current['distance'] + 1
        ];
    }
}


echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;

function calculateValue($values, $pos, $base, $program) {
    $aux = $values[$pos]['value'];
    if ($values[$pos]['mode'] === 2) {
        $aux += $base;
    }
    if ($values[$pos]['mode'] === 1) {
        $value = $aux;
    } else {
        if (isset($program[$aux])) {
            $value = $program[$aux];
        } else {
            $value = 0;
        }
    }
    return $value;
}

function executeProgram(&$program, &$pos, &$base, $input, $partial = false) {
    $numParams = [
        1 => 3,
        2 => 3,
        3 => 1,
        4 => 1,
        5 => 2,
        6 => 2,
        7 => 3,
        8 => 3,
        9 => 1,
        99 => 0
    ];
    
    while (true) {
        $values = [];
        $instruction = $program[$pos];
        $opcode = $instruction % 100;
        if (!isset($numParams[$opcode])) {
            return ['error' => true];
        }
        
        if ($opcode === 99) {
            return [
                'error' => false,
                'finish' => true,
            ];
        }
        $numValue = 1;
        
        for ($i = 0; $i < $numParams[$opcode]; $i++) {
            $dividend = 10 ** ($i + 2);
            $mode = intdiv($instruction, $dividend) % 10;
            $values[$numValue] = [
                'value' => $program[$pos + $numValue],
                'mode' => $mode
            ];
            $numValue++;
        }
        
        switch ($opcode) {
            case 1:
            case 2:
            case 5:
            case 6:
            case 7:
            case 8:
                $value1 = calculateValue($values, 1, $base, $program);
                $value2 = calculateValue($values, 2, $base, $program);
                
                if ($opcode != 5 && $opcode != 6) {
                    $destiny = $values[3]['value'];
                    if ($values[3]['mode'] === 2) {
                        $destiny += $base;
                    }
                }
                
                if ($opcode == 5) {
                    if ($value1 == 0) {
                        $advance = 3;
                    } else {
                        $advance = $value2 - $pos;
                    }
                } else if ($opcode == 6) {
                    if ($value1 != 0) {
                        $advance = 3;
                    } else {
                        $advance = $value2 - $pos;
                    }
                } else {
                    $advance = 4;
                }
                break;
            case 3:
                $destiny = $values[1]['value'];
                if ($values[1]['mode'] === 2) {
                    $destiny += $base;
                }
                $advance = 2;
                break;
            case 4:
            case 9:
                $value1 = calculateValue($values, 1, $base, $program);
                $advance = 2;
                break;
            
            default:
                return [];
        }
        
        switch ($opcode) {
            case 1:
                $program[$destiny] = $value1 + $value2;
                break;
            case 2:
                $program[$destiny] = $value1 * $value2;
                break;
            case 3:
                $program[$destiny] = $input;
                break;
            case 4:
                $output = $value1;
                $pos += $advance;
                if ($partial) {
                    return [
                        'error' => false,
                        'finish' => false,
                        'output' => $output
                    ];
                }
                break;
            case 7:
                $program[$destiny] = $value1 < $value2 ? 1 : 0;
                break;
            case 8:
                $program[$destiny] = $value1 === $value2 ? 1 : 0;
                break;
            case 9:
                $base += $value1;
        }
        $pos += $advance;
    }
}
