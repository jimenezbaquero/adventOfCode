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

foreach ($instrunctions as $instr) {
    executeInstruction($instr, $acc);
}

$solution = $acc;

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

function executeInstruction($instr, &$acc) {
    $execute = true;
    if($instr['conditional']) {
        if($instr['condition']['value1'] === 'acc') {
            $value1Cond = $acc;
        }else{
            $value1Cond = intval($instr['condition']['value1']);
        }
        if($instr['condition']['value2'] === 'acc') {
            $value2Cond = $acc;
        }else{
            $value2Cond = intval($instr['condition']['value2']);
        }
        if($instr['condition']['operator'] === '<') {
            $execute = $value1Cond < $value2Cond;
        }else if($instr['condition']['operator'] === '>') {
            $execute = $value1Cond > $value2Cond;
        }
    }
    
    if ($execute) {
        if($instr['value1'] === 'acc') {
            $value1 = $acc;
        }else{
            $value1 = intval($instr['value1']);
        }
        if($instr['value2'] === 'acc') {
            $value2 = $acc;
        }else{
            $value2 = intval($instr['value2']);
        }
        if($instr['operator'] === '+') {
            $acc = $value1 + $value2;
        }else if($instr['operator'] === '-') {
            $acc = $value1 - $value2;
        }
    }
}