
<?php

$start = microtime(true);

require_once('../../functions.php');

$data = loadFile('input.txt');
// $data = loadFile('test.txt');

$solver = new CircuitSolver($data);

if (!$solver->search()) {
    die("No se ha encontrado una solución.\n");
}

$result = $solver->getResult();

echo "Solution: " . $solver->getCost($result) . "\n";
echo "Time: " . round(microtime(true) - $start, 3) . "\n";
echo "Memory used: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB\n";
echo "Memory reserved: " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB\n";

class CircuitSolver
{
    private array $grid = [];
    private array $positions = [];
    private array $ids = [];
    private array $edges = [];
    private array $adj = [];
    private array $state = [];
    
    private array $degree = [];
    private array $unknown = [];
    
    private array $parent = [];
    private array $size = [];
    
    private array $edgeTrail = [];
    private array $unionTrail = [];
    
    private int $total = 0;
    
    private array $connections = [
        '|' => ['U', 'D'],
        '-' => ['L', 'R'],
        'F' => ['D', 'R'],
        '7' => ['D', 'L'],
        'L' => ['U', 'R'],
        'J' => ['U', 'L'],
    ];
    
    private array $opposite = [
        'U' => 'D',
        'D' => 'U',
        'L' => 'R',
        'R' => 'L',
    ];
    
    private array $tileByDirections = [
        'D,U' => '|',
        'L,R' => '-',
        'D,R' => 'F',
        'D,L' => '7',
        'R,U' => 'L',
        'L,U' => 'J',
    ];
    
    public function __construct(array $data)
    {
        foreach ($data as $line) {
            $line = rtrim($line, "\r\n");
            
            if ($line !== '') {
                $this->grid[] = str_split($line);
            }
        }
        
        $this->buildGrid();
        $this->buildEdges();
        $this->initializeState();
    }
    
    private function buildGrid(): void
    {
        $height = count($this->grid);
        $width = count($this->grid[0]);
        
        for ($r = 0; $r < $height; $r++) {
            for ($c = 0; $c < $width; $c++) {
                if ($this->grid[$r][$c] === '#') {
                    continue;
                }
                
                $id = $this->total++;
                
                $this->ids[$r][$c] = $id;
                $this->positions[$id] = [$r, $c];
                
                $this->adj[$id] = [];
                $this->degree[$id] = 0;
                $this->unknown[$id] = 0;
                
                $this->parent[$id] = $id;
                $this->size[$id] = 1;
            }
        }
    }
    
    private function buildEdges(): void
    {
        $height = count($this->grid);
        $width = count($this->grid[0]);
        
        $directions = [
            'R' => [0, 1],
            'D' => [1, 0],
        ];
        
        foreach ($this->positions as $id => [$r, $c]) {
            foreach ($directions as $direction => [$dr, $dc]) {
                $nr = $r + $dr;
                $nc = $c + $dc;
                
                if (
                    $nr >= $height ||
                    $nc >= $width ||
                    !isset($this->ids[$nr][$nc])
                ) {
                    continue;
                }
                
                $other = $this->ids[$nr][$nc];
                
                $edge = count($this->edges);
                
                $this->edges[$edge] = [$id, $other];
                
                $this->adj[$id][] = [$edge, $direction];
                $this->adj[$other][] = [
                    $edge,
                    $this->opposite[$direction]
                ];
            }
        }
        
        $this->state = array_fill(0, count($this->edges), -1);
        
        foreach ($this->adj as $id => $edges) {
            $this->unknown[$id] = count($edges);
        }
    }
    
    private function find(int $id): int
    {
        while ($this->parent[$id] !== $id) {
            $id = $this->parent[$id];
        }
        
        return $id;
    }
    
    private function assignEdge(int $edge, int $value): bool
    {
        if ($this->state[$edge] !== -1) {
            return $this->state[$edge] === $value;
        }
        
        $this->state[$edge] = $value;
        $this->edgeTrail[] = $edge;
        
        [$a, $b] = $this->edges[$edge];
        
        $this->unknown[$a]--;
        $this->unknown[$b]--;
        
        if ($value === 1) {
            $this->degree[$a]++;
            $this->degree[$b]++;
            
            $rootA = $this->find($a);
            $rootB = $this->find($b);
            
            if ($rootA === $rootB) {
                return $this->size[$rootA] === $this->total;
            }
            
            if ($this->size[$rootA] < $this->size[$rootB]) {
                [$rootA, $rootB] = [$rootB, $rootA];
            }
            
            $this->unionTrail[] = [
                $rootB,
                $rootA,
                $this->size[$rootA]
            ];
            
            $this->parent[$rootB] = $rootA;
            $this->size[$rootA] += $this->size[$rootB];
        }
        
        return true;
    }
    
    private function rollback(int $edgeSnapshot, int $unionSnapshot): void
    {
        while (count($this->unionTrail) > $unionSnapshot) {
            [$child, $root, $oldSize] = array_pop($this->unionTrail);
            
            $this->parent[$child] = $child;
            $this->size[$root] = $oldSize;
        }
        
        while (count($this->edgeTrail) > $edgeSnapshot) {
            $edge = array_pop($this->edgeTrail);
            
            [$a, $b] = $this->edges[$edge];
            
            if ($this->state[$edge] === 1) {
                $this->degree[$a]--;
                $this->degree[$b]--;
            }
            
            $this->unknown[$a]++;
            $this->unknown[$b]++;
            
            $this->state[$edge] = -1;
        }
    }
    
    private function initializeState(): bool
    {
        foreach ($this->positions as $id => [$r, $c]) {
            $tile = $this->grid[$r][$c];
            
            if ($tile === '.') {
                continue;
            }
            
            $required = $this->connections[$tile];
            
            $available = [];
            
            foreach ($this->adj[$id] as [$edge, $direction]) {
                $available[] = $direction;
            }
            
            foreach ($required as $direction) {
                if (!in_array($direction, $available, true)) {
                    return false;
                }
            }
            
            foreach ($this->adj[$id] as [$edge, $direction]) {
                $value = in_array($direction, $required, true) ? 1 : 0;
                
                if (!$this->assignEdge($edge, $value)) {
                    return false;
                }
            }
        }
        
        return true;
    }
    
    private function propagate(): bool
    {
        $queue = range(0, $this->total - 1);
        $queued = array_fill(0, $this->total, true);
        
        $index = 0;
        
        while ($index < count($queue)) {
            $id = $queue[$index++];
            $queued[$id] = false;
            
            $degree = $this->degree[$id];
            $unknown = $this->unknown[$id];
            
            if ($degree > 2 || $degree + $unknown < 2) {
                return false;
            }
            
            $forcedValue = null;
            
            if ($degree === 2) {
                $forcedValue = 0;
            } elseif ($degree + $unknown === 2) {
                $forcedValue = 1;
            }
            
            if ($forcedValue === null) {
                continue;
            }
            
            foreach ($this->adj[$id] as [$edge]) {
                if ($this->state[$edge] !== -1) {
                    continue;
                }
                
                if (!$this->assignEdge($edge, $forcedValue)) {
                    return false;
                }
                
                [$a, $b] = $this->edges[$edge];
                
                if (!$queued[$a]) {
                    $queue[] = $a;
                    $queued[$a] = true;
                }
                
                if (!$queued[$b]) {
                    $queue[] = $b;
                    $queued[$b] = true;
                }
            }
        }
        
        return true;
    }
    
    private function checkPotentialConnectivity(): bool
    {
        $visited = [0 => true];
        $queue = [0];
        $index = 0;
        
        while ($index < count($queue)) {
            $id = $queue[$index++];
            
            foreach ($this->adj[$id] as [$edge]) {
                if ($this->state[$edge] === 0) {
                    continue;
                }
                
                [$a, $b] = $this->edges[$edge];
                
                $next = $a === $id ? $b : $a;
                
                if (!isset($visited[$next])) {
                    $visited[$next] = true;
                    $queue[] = $next;
                }
            }
        }
        
        return count($visited) === $this->total;
    }
    
    private function isComplete(): bool
    {
        $root = $this->find(0);
        
        foreach ($this->positions as $id => $_) {
            if ($this->degree[$id] !== 2) {
                return false;
            }
            
            if ($this->find($id) !== $root) {
                return false;
            }
        }
        
        return true;
    }
    
    private function chooseEdge(): ?int
    {
        $bestEdge = null;
        $bestCount = PHP_INT_MAX;
        
        foreach ($this->positions as $id => $_) {
            if ($this->degree[$id] === 2 || $this->unknown[$id] === 0) {
                continue;
            }
            
            $count = $this->unknown[$id];
            
            if ($count < $bestCount) {
                $bestCount = $count;
                
                foreach ($this->adj[$id] as [$edge]) {
                    if ($this->state[$edge] === -1) {
                        $bestEdge = $edge;
                        break;
                    }
                }
            }
        }
        
        return $bestEdge;
    }
    
    public function search(): bool
    {
        $entryEdge = count($this->edgeTrail);
        $entryUnion = count($this->unionTrail);
        
        if (!$this->propagate()) {
            $this->rollback($entryEdge, $entryUnion);
            return false;
        }
        
        if (!$this->checkPotentialConnectivity()) {
            $this->rollback($entryEdge, $entryUnion);
            return false;
        }
        
        if ($this->isComplete()) {
            return true;
        }
        
        $edge = $this->chooseEdge();
        
        if ($edge === null) {
            $this->rollback($entryEdge, $entryUnion);
            return false;
        }
        
        [$a, $b] = $this->edges[$edge];
        
        $sameComponent = $this->find($a) === $this->find($b);
        
        $values = $sameComponent ? [0, 1] : [1, 0];
        
        foreach ($values as $value) {
            $branchEdge = count($this->edgeTrail);
            $branchUnion = count($this->unionTrail);
            
            if (
                $this->assignEdge($edge, $value) &&
                $this->search()
            ) {
                return true;
            }
            
            $this->rollback($branchEdge, $branchUnion);
        }
        
        $this->rollback($entryEdge, $entryUnion);
        
        return false;
    }
    
    public function getResult(): array
    {
        $result = $this->grid;
        
        foreach ($this->positions as $id => [$r, $c]) {
            $directions = [];
            
            foreach ($this->adj[$id] as [$edge, $direction]) {
                if ($this->state[$edge] === 1) {
                    $directions[] = $direction;
                }
            }
            
            sort($directions);
            
            $key = implode(',', $directions);
            
            if (!isset($this->tileByDirections[$key])) {
                throw new RuntimeException("Pieza inválida en $r,$c");
            }
            
            $result[$r][$c] = $this->tileByDirections[$key];
        }
        
        return $result;
    }
    
    public function getCost(array $grid): int
    {
        $baseCost = [
            '|' => 2,
            '-' => 3,
            'F' => 5,
            '7' => 7,
            'L' => 11,
            'J' => 13,
        ];
        
        $cost = 0;
        
        foreach ($grid as $r => $row) {
            foreach ($row as $c => $tile) {
                if (isset($baseCost[$tile])) {
                    $cost += $baseCost[$tile] * (1 + $r + 1000 * $c);
                }
            }
        }
        
        return $cost;
    }
}