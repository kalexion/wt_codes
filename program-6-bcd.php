<?php

function transpose(array $matrix)
{
    $result = [];

    for ($i = 0; $i < count($matrix[0]); $i++) {
        for ($j = 0; $j < count($matrix); $j++) {
            $result[$i][$j] = $matrix[$j][$i];
        }
    }

    return $result;
}

function print_matrix(array $matrix)
{
    foreach ($matrix as $row) {
        echo implode(" ", $row) . "<br>";
    }
}

function multiply(array $a, array $b)
{
    if (count($a[0]) != count($b)) {
        echo "Multiplication not possible<br>";
        return [];
    }

    $b = transpose($b);
    $result = [];

    for ($i = 0; $i < count($a); $i++) {
        for ($j = 0; $j < count($b); $j++) {
            $sum = 0;

            for ($k = 0; $k < count($a[0]); $k++) {
                $sum += $a[$i][$k] * $b[$j][$k];
            }

            $result[$i][$j] = $sum;
        }
    }

    return $result;
}

function add(array $a, array $b)
{
    if (count($a) != count($b) || count($a[0]) != count($b[0])) {
        echo "Addition not possible<br>";
        return [];
    }

    $result = [];

    for ($i = 0; $i < count($a); $i++) {
        for ($j = 0; $j < count($a[0]); $j++) {
            $result[$i][$j] = $a[$i][$j] + $b[$i][$j];
        }
    }

    return $result;
}

$a = [[1, 2], [3, 4]];
$b = [[5, 6], [7, 8]];

echo "Matrix 1:<br>";
print_matrix($a);

echo "<br>Matrix 2:<br>";
print_matrix($b);

echo "<br>Product:<br>";
print_matrix(multiply($a, $b));

echo "<br>Sum:<br>";
print_matrix(add($a, $b));
