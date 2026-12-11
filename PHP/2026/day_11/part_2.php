<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$instrunctions = [];
$acc = 2026;

foreach ($data as $line) {
    $conditional = false;
    $condition = [];
    $aux = explode(" ", $line);
    $operator = $aux[3];
    $value1 = $aux[2];
    $value2 = $aux[4];
    if(in_array('if', $aux)) {
        $conditional = true;
        $condition = [
            'operator' => $aux[7],
            'value1' => $aux[6],
            'value2' => $aux[8],
        ];
    }
    $instrunctions[] = [
        'operator' => $operator,
        'value1' => $value1,
        'value2' => $value2,
        'conditional' => $conditional,
        'condition' => $condition,
    ];
}

$ranges = [[2026, 2026]];

foreach (array_reverse($instrunctions) as $instr) {
    $ranges = inverseInstruction($instr, $ranges);
}

foreach ($ranges as $range) {
    $solution += $range[1] - $range[0] + 1;
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;


function inverseInstruction($instr, $ranges) {
    $return = [];
    
    foreach ($ranges as $range) {
        $left = $range[0];
        $right = $range[1];
        
        if ($instr['value1'] === 'acc') {
            $value = intval($instr['value2']);
            
            if ($instr['operator'] === '+') {
                $aux = [$left - $value, $right - $value];
            } else {
                $aux = [$left + $value, $right + $value];
            }
        } else {
            $value = intval($instr['value1']);
            
            if ($instr['operator'] === '+') {
                $aux = [$left - $value, $right - $value];
            } else {
                $aux = [$value - $right, $value - $left];
            }
        }
        
        if (!$instr['conditional']) {
            $return[] = $aux;
            continue;
        }
        
        $conditionValue = intval($instr['condition']['value2']);
        
        if ($instr['condition']['operator'] === '<') {
            $execute = [
                $aux[0],
                min($aux[1], $conditionValue - 1)
            ];
            
            $skip = [
                max($left, $conditionValue),
                $right
            ];
        } else {
            $execute = [
                max($aux[0], $conditionValue + 1),
                $aux[1]
            ];
            
            $skip = [
                $left,
                min($right, $conditionValue)
            ];
        }
        
        if ($execute[0] <= $execute[1]) {
            $return[] = $execute;
        }
        
        if ($skip[0] <= $skip[1]) {
            $return[] = $skip;
        }
    }
    
    usort($return, fn($a, $b) => $a[0] <=> $b[0]);
    
    $merged = [];
    
    foreach ($return as $range) {
        $last = count($merged) - 1;
        
        if ($last >= 0 && $range[0] <= $merged[$last][1] + 1) {
            $merged[$last][1] = max(
                $merged[$last][1],
                $range[1]
            );
        } else {
            $merged[] = $range;
        }
    }
    
    return $merged;
}

