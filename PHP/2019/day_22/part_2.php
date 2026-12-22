<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');

$size = 119315717514047;
$repetitions = 101741582076661;

$instructions = [];

foreach ($data as $line) {
    if ($line == 'deal into new stack') {
        $instruction = 'reverse';
        $value = null;
    } else {
        $aux = explode(' ', $line);
        
        if (str_contains($line, 'deal')) {
            $value = intval($aux[3]);
            $instruction = 'deal';
        } else {
            $value = intval($aux[1]);
            $instruction = 'cut';
        }
    }
    
    $instructions[] = [
        'instruction' => $instruction,
        'value' => $value
    ];
}

$shuffle = [
    'a' => 1,
    'b' => 0
];

foreach (array_reverse($instructions) as $instruction) {
    switch ($instruction['instruction']) {
        case 'reverse':
            $operation = [
                'a' => $size - 1,
                'b' => $size - 1
            ];
            break;
        
        case 'cut':
            $operation = [
                'a' => 1,
                'b' => mod($instruction['value'], $size)
            ];
            break;
        
        case 'deal':
            $operation = [
                'a' => invMod($instruction['value'], $size),
                'b' => 0
            ];
            break;
    }
    $shuffle = compose($shuffle, $operation, $size);
}

$shuffle = power($shuffle, $repetitions, $size);
$position = 2020;

$solution = mod(
    mulMod($shuffle['a'], $position, $size) + $shuffle['b'],
    $size
);

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;
