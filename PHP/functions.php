<?php
function loadFile($file,$trim=false){
    $rows = [];
    $input = fopen($file,'rb');
    while ($line = fgets($input)) {
        $line = trim($line,"\r\n\t");
        if($trim) {
            $line = trim($line);
        }
        $rows[] = $line;
    }
    return $rows;
}

function transpose($array) {
    $response = [];
    foreach ($array as $numRow => $row){
        foreach ($row as $numCol => $element){
            $response[$numCol][$numRow] = $element;
        }
    }
    return $response;
}

function rotate($array) {
    return array_map('array_reverse', transpose($array));
}

function flip($array) {
    return array_map('array_reverse', $array);
}

function matrixToString($matrix){
    $text = '';
    foreach ($matrix as $row){
        $text .= implode('',$row).'/';
    }
    $text = rtrim($text,'/');
    return $text;
}

function paint($array ,$key = null){
    $keys = array_keys($array);
    $minKey = min($keys);
    $maxKey = max($keys);
    for ($i = $minKey; $i <= $maxKey; $i++){
        $text = '';
        for ($j = $minKey; $j <= $maxKey; $j++){
            if(!is_null($key)){
                $text.=$array[$i][$j][$key];
            }else{
                $text .= $array[$i][$j];
            }
        }
        echo $text.PHP_EOL;
    }
    echo '---------------'.PHP_EOL;
}

function paintFull($array){
  foreach ($array as $i=>$row){
    echo implode('',$row).PHP_EOL;
  }
  echo '---------------'.PHP_EOL;
}

function removeFirst($array, $value)
{
    $key = array_search($value, $array, true);

    if ($key !== false) {
        unset($array[$key]);
    }

    return array_values($array);
}

function permutations(array $array): array
{
    if (count($array) <= 1) {
        return [$array];
    }

    $result = [];

    foreach ($array as $key => $value) {
        $remaining = $array;
        unset($remaining[$key]);

        foreach (permutations(array_values($remaining)) as $permutation) {
            $result[] = [$value, ...$permutation];
        }
    }

    return $result;
}

function circularPermutations(array $elements): array {
    $first = array_shift($elements);
    $permutations = permutations($elements);

    $result = [];

    foreach ($permutations as $permutation) {
        array_unshift($permutation, $first);
        $result[] = $permutation;
    }

    return $result;
}

function combinations(array $group, int $total): Generator
{
    $keys = array_keys($group);
    $count = count($keys);

    yield from generateCombinations($keys, $total, $count, 0, []);
}

function generateCombinations(
    array $keys,
    int $remaining,
    int $count,
    int $index,
    array $combination
): Generator {
    if ($index === $count - 1) {
        $combination[$keys[$index]] = $remaining;
        yield $combination;
        return;
    }

    for ($i = 0; $i <= $remaining; $i++) {
        $combination[$keys[$index]] = $i;

        yield from generateCombinations(
            $keys,
            $remaining - $i,
            $count,
            $index + 1,
            $combination
        );
    }
}

function factorial($n) {
    $result = 1;

    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }

    return $result;
}

function mcd($a, $b) {
    while ($b != 0) {
        [$a, $b] = [$b, $a % $b];
    }

    return abs($a);
}

function mcm($a, $b) {
    return intdiv($a, mcd($a, $b)) * $b;
}

function mcmArray($numbers) {
    return array_reduce($numbers, fn($carry, $number) => mcm($carry, $number), 1);
}

function strpos_all($haystack, $needle) {
    $positions = [];
    $position = 0;

    while (($position = strpos($haystack, $needle, $position)) !== false) {
        $positions[] = $position;
        $position++;
    }

    return $positions;
}

function sign($value){
    return $value <=> 0;
}

function variations(array $array, int $size): array
{
    if ($size == 0) {
        return [[]];
    }

    $result = [];

    foreach ($array as $value) {
        foreach (variations($array, $size - 1) as $variation) {
            $result[] = [$value, ...$variation];
        }
    }

    return $result;
}

function variationsWithoutRepeat(array $array, int $size): array
{
    $array = array_values($array);
    
    if ($size == 0) {
        return [[]];
    }
    
    $result = [];
    
    foreach ($array as $key => $value) {
        foreach (variationsWithoutRepeat(array_slice($array, $key + 1), $size - 1) as $variation) {
            $result[] = [$value, ...$variation];
        }
    }
    
    return $result;
}

function gaussJordan($matrix, $variables) {
    $rows = count($matrix);
    $pivotRow = 0;
    $pivots = [];
    
    for ($column = 0; $column < $variables; $column++) {
        $selectedRow = null;
        $pivots[$column] = $pivotRow;
        
        for ($row = $pivotRow; $row < $rows; $row++) {
            if (abs($matrix[$row][$column]) > 1e-10) {
                $selectedRow = $row;
                break;
            }
        }
        
        if ($selectedRow === null) {
            continue;
        }
        
        [$matrix[$pivotRow], $matrix[$selectedRow]] =
            [$matrix[$selectedRow], $matrix[$pivotRow]];
        
        $pivot = $matrix[$pivotRow][$column];
        
        for ($j = 0; $j <= $variables; $j++) {
            $matrix[$pivotRow][$j] /= $pivot;
        }
        
        for ($row = 0; $row < $rows; $row++) {
            if ($row === $pivotRow) {
                continue;
            }
            
            $factor = $matrix[$row][$column];
            
            for ($j = 0; $j <= $variables; $j++) {
                $matrix[$row][$j] -= $factor * $matrix[$pivotRow][$j];
            }
        }
        
        $pivotRow++;
    }
    
    return [
        'matrix' => $matrix,
        'pivots' => $pivots
    ];
}

function mod($a, $m) {
    return (($a % $m) + $m) % $m;
}

function mulMod($a, $b, $m) {
    $result = 0;
    
    while ($b > 0) {
        if ($b % 2 == 1) {
            $result = ($result + $a) % $m;
        }
        
        $a = ($a * 2) % $m;
        $b = intdiv($b, 2);
    }
    
    return $result;
}

function invMod($a, $m) {
    $t = 0;
    $newT = 1;
    
    $r = $m;
    $newR = mod($a, $m);
    
    while ($newR != 0) {
        $q = intdiv($r, $newR);
        
        $aux = $t - $q * $newT;
        $t = $newT;
        $newT = $aux;
        
        $aux = $r - $q * $newR;
        $r = $newR;
        $newR = $aux;
    }
    
    if ($r != 1) {
        return false;
    }
    
    return mod($t, $m);
}

function compose($f, $g, $m) {
    return [
        'a' => mulMod($g['a'], $f['a'], $m),
        'b' => mod(
            mulMod($g['a'], $f['b'], $m) + $g['b'],
            $m
        )
    ];
}

function power($f, $n, $m) {
    $result = [
        'a' => 1,
        'b' => 0
    ];
    
    while ($n > 0) {
        if ($n % 2 == 1) {
            $result = compose($result, $f, $m);
        }
        
        $f = compose($f, $f, $m);
        $n = intdiv($n, 2);
    }
    
    return $result;
}