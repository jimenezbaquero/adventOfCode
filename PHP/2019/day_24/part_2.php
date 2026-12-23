<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$solution = 0;

$grid = [];

foreach ($data as $row => $line) {
    foreach (str_split($line) as $col => $char) {
        $grid[0][$row][$col] = $char;
    }
}

for ($minute = 0; $minute < 200; $minute++) {

    $newGrid = [];

    $minLevel = min(array_keys($grid)) - 1;
    $maxLevel = max(array_keys($grid)) + 1;

    for ($level = $minLevel; $level <= $maxLevel; $level++) {

        for ($row = 0; $row < 5; $row++) {
            for ($col = 0; $col < 5; $col++) {

                if ($row == 2 && $col == 2) {
                    $newGrid[$level][$row][$col] = '?';
                    continue;
                }

                $bugs = countBugs($level, $row, $col, $grid);

                $cell = $grid[$level][$row][$col] ?? '.';

                if ($cell == '.') {
                    $newGrid[$level][$row][$col] = ($bugs == 1 || $bugs == 2) ? '#' : '.';
                } else {
                    $newGrid[$level][$row][$col] = ($bugs == 1) ? '#' : '.';
                }
            }
        }
    }

    $grid = $newGrid;
}

foreach ($grid as $level => $levelGrid) {
    foreach ($levelGrid as $row) {
        foreach ($row as $cell) {
            if ($cell == '#') {
                $solution++;
            }
        }
    }
}

echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;


function countBugs($level, $row, $col, $grid) {

    $movements = [
        [-1, 0],
        [1, 0],
        [0, -1],
        [0, 1]
    ];

    $bugs = 0;

    foreach ($movements as [$movementY, $movementX]) {

        $newRow = $row + $movementY;
        $newCol = $col + $movementX;

        if ($newRow < 0) {
            $bugs += ($grid[$level - 1][1][2] ?? '.') == '#' ? 1 : 0;
            continue;
        }

        if ($newRow > 4) {
            $bugs += ($grid[$level - 1][3][2] ?? '.') == '#' ? 1 : 0;
            continue;
        }

        if ($newCol < 0) {
            $bugs += ($grid[$level - 1][2][1] ?? '.') == '#' ? 1 : 0;
            continue;
        }

        if ($newCol > 4) {
            $bugs += ($grid[$level - 1][2][3] ?? '.') == '#' ? 1 : 0;
            continue;
        }

        if ($newRow == 2 && $newCol == 2) {

            if ($movementY == 1) {
                for ($i = 0; $i < 5; $i++) {
                    $bugs += ($grid[$level + 1][0][$i] ?? '.') == '#' ? 1 : 0;
                }
            }

            if ($movementY == -1) {
                for ($i = 0; $i < 5; $i++) {
                    $bugs += ($grid[$level + 1][4][$i] ?? '.') == '#' ? 1 : 0;
                }
            }

            if ($movementX == 1) {
                for ($i = 0; $i < 5; $i++) {
                    $bugs += ($grid[$level + 1][$i][0] ?? '.') == '#' ? 1 : 0;
                }
            }

            if ($movementX == -1) {
                for ($i = 0; $i < 5; $i++) {
                    $bugs += ($grid[$level + 1][$i][4] ?? '.') == '#' ? 1 : 0;
                }
            }

            continue;
        }

        $bugs += ($grid[$level][$newRow][$newCol] ?? '.') == '#' ? 1 : 0;
    }

    return $bugs;
}
