<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
//$data = loadFile('test.txt');

$originalProgram = array_map(
    fn($v) => intval($v),
    explode(",", $data[0])
);


$solution = 0;

$x = 0;
$y = 100;

while (true) {
    
    while (checkPoint($originalProgram, $x, $y) === 0) {
        $x++;
    }
    
    if (checkPoint($originalProgram, $x + 99, $y - 99) === 1) {
        $solution = $x * 10000 + ($y - 99);
        break;
    }
    
    $y++;
}


echo 'Solution : ' . $solution . PHP_EOL;
echo 'Time: ' . number_format(microtime(true) - $start, 2) . PHP_EOL;
echo 'Memory used: ' . number_format(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB' . PHP_EOL;
echo 'Memory reserved: ' . number_format(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB' . PHP_EOL;


function checkPoint($originalProgram, $x, $y)
{
    $program = $originalProgram;
    
    $inputs = [$x, $y];
    $outputs = [];
    
    $base = 0;
    $pos = 0;
    
    $numParams = [
        1 => 3,
        2 => 3,
        3 => 1,
        4 => 1,
        5 => 2,
        6 => 2,
        7 => 3,
        8 => 3,
        9 => 1,
        99 => 0
    ];
    
    while (true) {
        
        $values = [];
        
        $instruction = $program[$pos] ?? 0;
        $opcode = $instruction % 100;
        
        if (!isset($numParams[$opcode])) {
            throw new RuntimeException('Instrucción incorrecta: ' . $opcode);
        }
        
        if ($opcode === 99) {
            break;
        }
        
        $numValue = 1;
        
        for ($i = 0; $i < $numParams[$opcode]; $i++) {
            
            $dividend = 10 ** ($i + 2);
            $mode = intdiv($instruction, $dividend) % 10;
            
            $values[$numValue] = [
                'value' => $program[$pos + $numValue] ?? 0,
                'mode' => $mode
            ];
            
            $numValue++;
        }
        
        switch ($opcode) {
            
            case 1:
            case 2:
            case 5:
            case 6:
            case 7:
            case 8:
                
                $value1 = calculateValue($values, 1, $base, $program);
                $value2 = calculateValue($values, 2, $base, $program);
                
                if ($opcode != 5 && $opcode != 6) {
                    
                    $destiny = $values[3]['value'];
                    
                    if ($values[3]['mode'] === 2) {
                        $destiny += $base;
                    }
                }
                
                if ($opcode == 5) {
                    
                    if ($value1 != 0) {
                        $pos = $value2;
                        continue 2;
                    }
                    
                    $advance = 3;
                    
                } else if ($opcode == 6) {
                    
                    if ($value1 == 0) {
                        $pos = $value2;
                        continue 2;
                    }
                    
                    $advance = 3;
                    
                } else {
                    
                    $advance = 4;
                }
                
                break;
            
            case 3:
                
                $destiny = $values[1]['value'];
                
                if ($values[1]['mode'] === 2) {
                    $destiny += $base;
                }
                
                $program[$destiny] = array_shift($inputs);
                
                $advance = 2;
                
                break;
            
            case 4:
            case 9:
                
                $value1 = calculateValue($values, 1, $base, $program);
                
                $advance = 2;
                
                break;
        }
        
        switch ($opcode) {
            
            case 1:
                $program[$destiny] = $value1 + $value2;
                break;
            
            case 2:
                $program[$destiny] = $value1 * $value2;
                break;
            
            case 4:
                $outputs[] = $value1;
                break;
            
            case 7:
                $program[$destiny] = $value1 < $value2 ? 1 : 0;
                break;
            
            case 8:
                $program[$destiny] = $value1 == $value2 ? 1 : 0;
                break;
            
            case 9:
                $base += $value1;
                break;
        }
        
        $pos += $advance;
    }
    
    return $outputs[0];
}


function calculateValue($values, $pos, $base, $program)
{
    $aux = $values[$pos]['value'];
    
    if ($values[$pos]['mode'] === 2) {
        $aux += $base;
    }
    
    if ($values[$pos]['mode'] === 1) {
        $value = $aux;
    } else {
        $value = $program[$aux] ?? 0;
    }
    
    return $value;
}
