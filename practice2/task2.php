<?php
// начальные данные
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

// разбиваем строку на массив по запятым
$items = explode(",", $data);

// делаем пустые масивы для цен и товаров
$names = [];
$prices = [];


foreach ($items as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0]; // добавляем название в массив
    $prices[] = (int)$parts[1]; // Добавляем цену делая из строки число
}

// сп товаров вывод
echo "Товары:<br>";
for ($i = 0; $i < count($names); $i++) {
    echo $names[$i] . " — " . $prices[$i] . " руб.<br>";
}

// общая сумма всех цуен
$total = array_sum($prices);
echo "Общая сумма: " . $total . " руб.<br>";

// счет средний цены
$avg = round($total / count($prices));
echo "Средняя цена: " . $avg . " руб.<br>";

// макс и мин цена
$max = max($prices);
$min = min($prices);

// вывод деш и дорог товара
echo "Самый дорогой: " . $names[array_search($max, $prices)] . " — " . $max . " руб.<br>";
echo "Самый дешёвый: " . $names[array_search($min, $prices)] . " — " . $min . " руб.<br>";

// сортировка масива по алфавиту
sort($names);
// сбор масива в строку и вывод
echo "По алфавиту: " . implode(", ", $names);
?>
