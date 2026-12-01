<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

function formatPrice($p) {
    return $p . " руб.";
}

echo "Товары:<br>";
for ($i = 0; $i < count($names); $i++) {
    echo $names[$i] . " — " . formatPrice($prices[$i]) . "<br>";
}

$total = array_sum($prices);
$avg = round($total / count($prices));

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Средняя цена: " . formatPrice($avg) . "<br>";

$max = max($prices);
$min = min($prices);
echo "Самый дорогой: " . $names[array_search($max, $prices)] . " — " . formatPrice($max) . "<br>";
echo "Самый дешёвый: " . $names[array_search($min, $prices)] . " — " . formatPrice($min) . "<br>";

sort($names);
echo "По алфавиту: " . implode(", ", $names);
?>