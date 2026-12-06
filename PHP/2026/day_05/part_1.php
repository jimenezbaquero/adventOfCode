
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$value = 0;
$buttons = explode(' ', trim($data[0]));

$variations = variations($buttons, 3);

foreach ($variations as $variation) {
    $value = 0;
    foreach ($variation as $button) {
        pulseButton($button, $value);
    }
    $solutions[$value] = implode(',', $variation);
}
ksort($solutions);
print_r($solutions);
$solution = array_sum(array_keys($solutions));

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;

function pulseButton($button, &$value) {
    $button = str_replace(['[',']'],  '', $button);
    if(is_numeric($button)) {
        if ($value == '0') {
            $value = $button;
        } else {
            $value .= $button;
        }
    }else if(str_contains($button, '*')){
        $value = intval($value) * intval(str_replace('*', '', $button));
    }else if(str_contains($button, '/')){
        $value = floor(intval($value) / intval(str_replace('/', '', $button)));
    }else if(str_contains($button, '->')){
        $aux = explode('->', $button);
        $value = str_replace($aux[0], $aux[1], $value);
    }else if($button == 'oct'){
        $value = decoct(intval($value));
    }else if($button == 'bksp'){
        $value = substr($value, 0, -1);
        if($value == ''){
            $value = 0;
        }
    }else{
        throw new Exception('Invalid button');
    }
    $value = (string)$value;
}
