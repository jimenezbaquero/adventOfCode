
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];

$allPossibilities = ['|', '-', 'F', '7', 'L', 'J'];

foreach ($data as $row => $line) {
    foreach (str_split($line) as $column => $char) {
        $possibilities = $char == '.' ? $allPossibilities : [$char];
        
        $grid[$row][$column] = [
            'value' => $char,
            'possibilities' => $possibilities
        ];
    }
}

$numRows = count($grid);
$numColumns = count($grid[0]);

$directions = [
    'D' => [1, 0],
    'U' => [-1, 0],
    'R' => [0, 1],
    'L' => [0, -1]
];

$opposites = [
    'D' => 'U',
    'U' => 'D',
    'R' => 'L',
    'L' => 'R'
];

$connections = [
    '|' => ['U', 'D'],
    '-' => ['L', 'R'],
    'F' => ['D', 'R'],
    '7' => ['D', 'L'],
    'L' => ['U', 'R'],
    'J' => ['U', 'L'],
    '#' => []
];

$changes = true;

while ($changes) {
    $changes = false;
    
    foreach ($grid as $row => $line) {
        foreach ($line as $column => $char) {
            
            if ($char['value'] == '#') {
                continue;
            }
            
            $possibilities = [];
            
            foreach ($char['possibilities'] as $possibility) {
                
                $valid = true;
                
                foreach ($directions as $key => $direction) {
                    
                    $nextRow = $row + $direction[0];
                    $nextColumn = $column + $direction[1];
                    
                    $connects = in_array($key, $connections[$possibility]);
                    
                    if (!isset($grid[$nextRow][$nextColumn])) {
                        if ($connects) {
                            $valid = false;
                            break;
                        }
                        
                        continue;
                    }
                    
                    $compatible = false;
                    
                    foreach ($grid[$nextRow][$nextColumn]['possibilities'] as $neighbour) {
                        
                        $neighbourConnects = in_array(
                            $opposites[$key],
                            $connections[$neighbour]
                        );
                        
                        if ($connects == $neighbourConnects) {
                            $compatible = true;
                            break;
                        }
                    }
                    
                    if (!$compatible) {
                        $valid = false;
                        break;
                    }
                }
                
                if ($valid) {
                    $possibilities[] = $possibility;
                }
            }
            
            if ($possibilities != $char['possibilities']) {
                $grid[$row][$column]['possibilities'] = $possibilities;
                $changes = true;
            }
            
            if (count($possibilities) == 1) {
                $grid[$row][$column]['value'] = $possibilities[0];
            }
        }
    }
}

$times = [
    '|' => 2,
    '-' => 3,
    'F' => 5,
    '7' => 7,
    'L' => 11,
    'J' => 13
];

foreach ($grid as $row => $line) {
    foreach ($line as $column => $char) {
        if (isset($times[$char['value']])) {
            $solution += $times[$char['value']] * (1 + $row + 1000 * $column);
        }
    }
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;
