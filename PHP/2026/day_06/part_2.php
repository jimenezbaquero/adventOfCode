
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');

$grid = [];

foreach ($data as $line) {
    $aux = explode('-', trim($line));
    $node = $aux[0];

    foreach (explode(',', $aux[1]) as $n) {
        $grid[$node][] = $n;
        $grid[$n][] = $node;
    }
}

$bfs = function($start) use ($grid) {
    $distances = [$start => 0];
    $queue = new SplQueue();
    $queue->enqueue($start);

    while (!$queue->isEmpty()) {
        $node = $queue->dequeue();

        foreach ($grid[$node] as $next) {
            if (isset($distances[$next])) {
                continue;
            }

            $distances[$next] = $distances[$node] + 1;
            $queue->enqueue($next);
        }
    }

    return $distances;
};

// Obtener las cuatro esquinas.
$corners = [];

foreach ($grid as $node => $neighbors) {
    if (count($neighbors) == 2) {
        $corners[] = $node;
    }
}

// Elegir una esquina y sus dos esquinas adyacentes.
$c = $corners[0];
$dc = $bfs($c);

$adjacent = [];

foreach ($corners as $corner) {
    if ($corner != $c && $dc[$corner] == 40) {
        $adjacent[] = $corner;
    }
}

$a = $adjacent[0];
$b = $adjacent[1];

$da = $bfs($a);
$db = $bfs($b);

// Calcular coordenadas relativas de todos los nodos.
$coordinates = [];

foreach ($grid as $node => $neighbors) {
    $i = (40 + $dc[$node] - $da[$node]) / 2;
    $j = (40 + $dc[$node] - $db[$node]) / 2;

    $coordinates[$node] = [(int)$i, (int)$j];
}

// Encontrar la orientación que coincide con las tres referencias.
$references = [
    '1' => [47, 30],
    '2' => [29, 59],
    '3' => [56, 35]
];

[$i1, $j1] = $coordinates['1'];
[$x1, $y1] = $references['1'];

$solution = null;

foreach ([0, 1] as $swap) {
    foreach ([-1, 1] as $sx) {
        foreach ([-1, 1] as $sy) {
            $transform = function($i, $j) use ($swap, $sx, $sy) {
                if ($swap) {
                    return [$sx * $j, $sy * $i];
                }

                return [$sx * $i, $sy * $j];
            };

            [$u1, $v1] = $transform($i1, $j1);

            $tx = $x1 - $u1;
            $ty = $y1 - $v1;

            $valid = true;

            foreach ($references as $id => [$x, $y]) {
                [$i, $j] = $coordinates[$id];
                [$u, $v] = $transform($i, $j);

                if ($u + $tx != $x || $v + $ty != $y) {
                    $valid = false;
                    break;
                }
            }

            if ($valid) {
                [$i, $j] = $coordinates['2026'];
                [$u, $v] = $transform($i, $j);

                $solution = ($u + $tx) . ',' . ($v + $ty);
                break 3;
            }
        }
    }
}

echo "Solution : $solution" . PHP_EOL;
echo "Time: " . round(microtime(true) - $start, 3) . PHP_EOL;
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB" . PHP_EOL;
