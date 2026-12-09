
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;
$grid = [];
$deleted = [];

foreach($data as $line) {
    $aux = explode('-', trim($line));
    $node = $aux[0];
    $nodes = explode(',', $aux[1]);
    foreach ($nodes as $n) {
        $grid[$node][] = $n;
        $grid[$n][] = $node;
    }
}

while(count($grid) > 1) {
    $aux = [];
    foreach ($grid as $key => $value) {
        $nodesCount = count($value);
        if ($nodesCount < 3) {
            $aux[] = $key;
        }else {
            foreach ($grid[$key] as $node) {
                if (isset($deleted[$node])) {
                    $aux[] = $key;
                    continue 2;
                }
            }
        }
    }
    foreach ($aux as $key) {
        unset($grid[$key]);
        $deleted[$key] = true;
    }
}

$solution = array_keys($grid)[0];

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;

