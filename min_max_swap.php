<?php

// Исходный массив
$array =  [1, 0, 6, 9, 4, 5, 2, 3, 8, 7]; 

// Инициализация минимального и максимального элементов
$min = $array[0];
$max = $array[0];

$min_index = 0;
$max_index = 0;

// Поиск минимального и максимального элементов
foreach ($array as $key => $value) {

    if ($min > $value) {
        $min = $value;
        $min_index = $key;
    }

    if ($max < $value) {
        $max = $value;
        $max_index = $key;
    }
}

// Вывод исходного массива
echo "<h2>Исходный массив</h2>";
echo "<pre>";
print_r($array);
echo "</pre>";

// Вывод найденных элементов
echo "<h2>Поиск минимума и максимума</h2>";

echo "Минимум: $min, индекс: $min_index<br>";
echo "Максимум: $max, индекс: $max_index<br>";

// Обмен элементов местами
$temp = $array[$min_index];
$array[$min_index] = $array[$max_index];
$array[$max_index] = $temp;

// Вывод итогового массива
echo "<h2>Массив после обмена</h2>";
echo "<pre>";
print_r($array);
echo "</pre>";

?>
