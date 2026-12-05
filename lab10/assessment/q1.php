<?php
// ID: 2106071
// Name: Arwa Badr

//  (iterative)
function power($base, $exp) {
    $result = 1;
    $n = abs($exp);
    for ($i = 0; $i < $n; $i++) {
        $result *= $base;
    }
    return $exp < 0 ? 1 / $result : $result;
}

// (recursive)
function powerRec($base, $exp) {
    if ($exp == 0) return 1;
    if ($exp < 0) return 1 / powerRec($base, -$exp);
    return $base * powerRec($base, $exp - 1);
}

echo "2^10 = " . power(2, 10) . "<br>";             // 1024
echo "3^4 (recursive) = " . powerRec(3, 4) . "<br>"; // 81
echo "2^-2 = " . power(2, -2);                       // 0.25