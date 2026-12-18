
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = '';
$phases = 100;
$repetitions = 10000;

$code = str_split($data[0]);

$offset = intval(substr($data[0], 0, 7));

$size = count($code) * $repetitions;
$code = [];

for ($i = $offset; $i < $size; $i++) {
    $code[] = intval($data[0][$i % count(str_split($data[0]))]);
}

$phase = 1;

while($phase <= $phases) {
    $newCode = [];
    $aux = 0;

    for ($i = count($code) - 1; $i >= 0; $i--) {
        $aux += $code[$i];
        $newCode[$i] = $aux % 10;
    }

    $code = $newCode;
    $phase++;
}

for($i = 0; $i < 8; $i++) {
    $solution .= $code[$i];
}

echo 'Solution : '.$solution.PHP_EOL;
echo 'Time: '.number_format(microtime(true) - $start, 2).PHP_EOL;
echo 'Memory used: '.number_format(memory_get_peak_usage() / 1024 / 1024, 2).' MB'.PHP_EOL;
echo 'Memory reserved: '.number_format(memory_get_peak_usage(true) / 1024 / 1024, 2).' MB'.PHP_EOL;
