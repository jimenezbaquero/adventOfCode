<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$originalProgram = array_map(function ($v) {
    return intval($v);
}, explode(",", $data[0]));
$posProgram = 0;
$base = 0;

$solution = 0;
$cont = 0;
$grids = [];
$column = 0;
$row = 0;
$startPos = [];
$startDirection = null;
$program = $originalProgram;

while (true) {
    $result = executeProgram($program, $posProgram, $base, 1);
    if ($result['error']) {
        echo 'Se ha producido un error' . PHP_EOL;
        break;
    }
    if ($result['finish']) {
        break;
    }

    switch ($result['output']) {
        case 94;
            $direction = 'N';
            $startPos = [$row, $column];
            $grids[$row][$column] = '#';
            $column++;
            break;
        case 118;
            $direction = 'S';
            $startPos = [$row, $column];
            $grids[$row][$column] = '#';
            $column++;
            break;
        case 60;
            $direction = 'W';
            $startPos = [$row, $column];
            $grids[$row][$column] = '#';
            $column++;
            break;
        case 62;
            $direction = 'E';
            $startPos = [$row, $column];
            $grids[$row][$column] = '#';
            $column++;
            break;
        case 35:
            $grids[$row][$column] = '#';
            $column++;
            break;
        case 46:
            $grids[$row][$column] = '.';
            $column++;
            break;
        case 10:
            $column = 0;
            $row++;
            break;
        default:
            echo 'Valor no válido' . PHP_EOL;
            break 2;
    }
}

$directions = [
    'N' => [-1, 0],
    'E' => [0, 1],
    'S' => [1, 0],
    'W' => [0, -1]
];

$directionOrder = ['N', 'E', 'S', 'W'];

$position = $startPos;
$currentDirection = array_search($direction, $directionOrder);

$visited = [];
$route = [];

$steps = 0;
$turn = null;

while (true) {
    $nextRow = $position[0] + $directions[$directionOrder[$currentDirection]][0];
    $nextColumn = $position[1] + $directions[$directionOrder[$currentDirection]][1];

    $edge = getEdgeKey(
        $position[0],
        $position[1],
        $nextRow,
        $nextColumn
    );

    if (($grids[$nextRow][$nextColumn] ?? '.') === '#' && !isset($visited[$edge])) {
        $visited[$edge] = true;
        $position = [$nextRow, $nextColumn];
        $steps++;
        continue;
    }

    $left = ($currentDirection + 3) % 4;
    $right = ($currentDirection + 1) % 4;

    $nextDirection = null;
    $nextTurn = null;

    foreach ([$left => 'L', $right => 'R'] as $candidate => $value) {
        $nextRow = $position[0] + $directions[$directionOrder[$candidate]][0];
        $nextColumn = $position[1] + $directions[$directionOrder[$candidate]][1];

        $edge = getEdgeKey(
            $position[0],
            $position[1],
            $nextRow,
            $nextColumn
        );

        if (($grids[$nextRow][$nextColumn] ?? '.') === '#' && !isset($visited[$edge])) {
            $nextDirection = $candidate;
            $nextTurn = $value;
            break;
        }
    }

    if ($nextDirection === null) {
        if ($steps > 0) {
            $route[] = $steps;
        }

        break;
    }

    if ($steps > 0) {
        $route[] = $steps;
    }

    $route[] = $nextTurn;

    $steps = 0;
    $currentDirection = $nextDirection;
}

$functions = getFunctions($route);

$input = implode(',', $functions['main']) . "\n";
$input .= implode(',', $functions['A']) . "\n";
$input .= implode(',', $functions['B']) . "\n";
$input .= implode(',', $functions['C']) . "\n";
$input .= "n\n";

$input = array_map('ord', str_split($input));

$program = $originalProgram;
$program[0] = 2;
$posProgram = 0;
$inputPosition = 0;
$base = 0;

$list = '';

while (true) {
    $result = executeProgram($program, $posProgram, $base, $input, $inputPosition);

    if ($result['error']) {
        echo 'Se ha producido un error' . PHP_EOL;
        print_r($result);
        break;
    }

    if ($result['finish']) {
        break;
    }

    if ($result['output'] > 255) {
        $solution = $result['output'];
    } else {
        $list .= chr($result['output']);
    }
}

echo $list . PHP_EOL;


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

function executeProgram(&$program, &$pos, &$base, $input, &$inputPosition = null) {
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
            return [
                'error' => true,
                'position' => $pos,
                'instruction' => $instruction,
                'opcode' => $opcode,
                'inputPosition' => $inputPosition
            ];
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
                if (is_array($input)) {
                    $program[$destiny] = $input[$inputPosition++];
                } else {
                    $program[$destiny] = $input;
                }
                break;
            case 4:
                $output = $value1;
                $pos += $advance;
                return [
                    'error' => false,
                    'finish' => false,
                    'output' => $output
                ];
            case 7:
                $program[$destiny] = $value1 < $value2 ? 1 : 0;
                break;
            case 8:
                $program[$destiny] = $value1 == $value2 ? 1 : 0;
                break;
            case 9:
                $base += $value1;
        }
        $pos += $advance;
    }
}

function getEdgeKey($row1, $column1, $row2, $column2) {
    $point1 = "$row1,$column1";
    $point2 = "$row2,$column2";

    return strcmp($point1, $point2) < 0
        ? "$point1-$point2"
        : "$point2-$point1";
}

function getFunctions($route)
{
    $functions = [];
    $main = [];

    $search = function ($position) use (&$search, &$functions, &$main, $route) {
        if ($position === count($route)) {
            return true;
        }

        if (strlen(implode(',', $main)) > 20) {
            return false;
        }

        foreach ($functions as $name => $function) {
            $length = count($function);

            if (array_slice($route, $position, $length) !== $function) {
                continue;
            }

            $main[] = $name;

            if ($search($position + $length)) {
                return true;
            }

            array_pop($main);
        }

        if (count($functions) === 3) {
            return false;
        }

        $name = ['A', 'B', 'C'][count($functions)];

        for ($length = 2; $position + $length <= count($route); $length += 2) {
            $function = array_slice($route, $position, $length);

            if (strlen(implode(',', $function)) > 20) {
                break;
            }

            $functions[$name] = $function;
            $main[] = $name;

            if ($search($position + $length)) {
                return true;
            }

            array_pop($main);
            unset($functions[$name]);
        }

        return false;
    };

    if (!$search(0)) {
        return false;
    }

    return [
        'main' => $main,
        'A' => $functions['A'],
        'B' => $functions['B'],
        'C' => $functions['C'],
    ];
}
