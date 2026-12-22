<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$instructions = [];
$cards = [];
$size = 10007;

for($i = 0; $i < $size; $i++) {
    $cards[$i] = $i;
}

foreach ($data as $line) {
    if($line == 'deal into new stack'){
        $instruction = 'reverse';
        $value = null;
    }else{
        $aux = explode(' ', $line);
        if(str_contains($line, 'deal')){
            $value = intval($aux[3]);
            $instruction = 'deal';
        }else{
            $value = intval($aux[1]);
            $instruction = 'cut';
        }
    }
    $instructions[] = [
        'instruction' => $instruction,
        'value' => $value
    ];
}

foreach ($instructions as $instruction) {
    $newCards = [];
    switch ($instruction['instruction']) {
        case 'reverse':
            foreach ($cards as $order => $card) {
                $newCards[$size - 1 - $order] = $card;
            }
            break;
        case 'cut':
            foreach ($cards as $order => $card) {
                $newCards[(($order - $instruction['value']) % $size + $size) % $size] = $card;
            }
            break;
        case 'deal':
            foreach ($cards as $order => $card) {
                $newCards[($order * $instruction['value']) % $size] = $card;
            }
            break;
    }
    ksort($newCards);
    $cards = $newCards;
}

$solution = array_search(2019, $cards);

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;

