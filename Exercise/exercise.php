<?php

function add($a, $b) { return $a + $b; }
function sub($a, $b) { return $a - $b; }
function mul($a, $b) { return $a * $b; }
function div($a, $b) { return $b == 0 ? 0 : $a / $b; }

function type($n) {
    return $n == 0 ? 'Zero' : ($n % 2 == 0 ? 'Even' : 'Odd');
}

function prime($n) {
    if ($n < 2) return false;
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

$a = $b = 100;
$results = [
    'Addition' => add($a, $b),
    'Subtraction' => sub($a, $b),
    'Multiplication' => mul($a, $b),
    'Division' => div($a, $b)
];

echo "Output:<br>";
foreach ($results as $name => $value) {
    echo "$name: $value - " . type($value) . ' - ';
    echo prime($value) ? "Prime<br>" : "Not Prime<br>";
}

?>
