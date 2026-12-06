
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;

foreach ($data as $barcode) {

    $length = strlen($barcode);

    for ($size = 1; $size <= $length; $size++) {

        $instructions = str_repeat('?', $size);
        $valid = true;

        for ($i = 0; $i < $length; $i++) {

            $char = $barcode[$i];

            if ($char == '?') {
                continue;
            }

            $position = $i % $size;

            if ($instructions[$position] == '?') {
                $instructions[$position] = $char;
            } elseif ($instructions[$position] != $char) {
                $valid = false;
                break;
            }
        }

        if ($valid) {
            $solution += $size;
            break;
        }
    }
}

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
