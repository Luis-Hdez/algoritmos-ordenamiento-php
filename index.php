<?php
// Problema de Ordenar Lista con Bubble Sort:
// Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort. La lista puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes y después de aplicar el algoritmo.
function bubbleSortDescendente($array)
{
    $n = count($array);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($array[$j] < $array[$j + 1]) {
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }
    return $array;
}

$numeros = [5, -2, 8, 0, 5, 1];
echo "Lista con Bubble Sort: " . implode(", ", $numeros) . "\n";
$numerosDescendentes = bubbleSortDescendente($numeros);
echo "Lista sin Bubble Sort: " . implode(", ", $numerosDescendentes) . "\n";



// Problema de Ordenar Lista con Merge Sort:
// Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort. Muestra la lista antes y después de aplicar el algoritmo.

function mergeSort($array)
{
    $n = count($array);
    if ($n <= 1) {
        return $array;
    }

    $mid = floor($n / 2);
    $left = array_slice($array, 0, $mid);
    $right = array_slice($array, $mid);

    $left = mergeSort($left);
    $right = mergeSort($right);

    return merge($left, $right);
}

function merge($left, $right)
{
    $resultado = [];
    $leftIndex = 0;
    $rightIndex = 0;

    while ($leftIndex < count($left) && $rightIndex < count($right)) {
        if ($left[$leftIndex] < $right[$rightIndex]) {
            $resultado[] = $left[$leftIndex];
            $leftIndex++;
        } else {
            $resultado[] = $right[$rightIndex];
            $rightIndex++;
        }
    }

    while ($leftIndex < count($left)) {
        $resultado[] = $left[$leftIndex];
        $leftIndex++;
    }
    while ($rightIndex < count($right)) {
        $resultado[] = $right[$rightIndex];
        $rightIndex++;
    }

    return $resultado;
}

$palabras = ["xanzana", "uva", "pera", "anona", "mandarina"];
echo "Lista sin Merge Sort: " . implode(", ", $palabras) . "\n";
$palabrasOrdenadas = mergeSort($palabras);
echo "Lista con Merge Sort: " . implode(", ", $palabrasOrdenadas) . "\n";


// Problema de Ordenar Lista con Insertion Sort:
// Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. Muestra la lista antes y después de aplicar el algoritmo.

function insertionSort($array)
{
    $n = count($array);
    for ($i = 1; $i < $n; $i++) {
        $key = $array[$i];
        $j = $i - 1;

        while ($j >= 0 && $array[$j] > $key) {
            $array[$j + 1] = $array[$j];
            $j = $j - 1;
        }
        $array[$j + 1] = $key;
    }
    return $array;
}

$nombres = ["Luis", "Fernando", "Juanito", "Pedrito", "Ximena"];
echo "Lista de nombres antes del Insertion Sort: " . implode(", ", $nombres) . "\n";
$nombres = insertionSort($nombres);
echo "Lista de nombres después del Insertion Sort: " . implode(", ", $nombres) . "\n";
