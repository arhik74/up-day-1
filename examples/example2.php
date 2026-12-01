<?php
$price = 250;
$count = 7;

$total    = $price * $count;
$discount = $total * 0.10;
$toPay    = $total - $discount;

echo "Сумма: $total руб.<br>";
echo "Скидка: $discount руб.<br>";
echo "К оплате: $toPay руб.<br>";
echo "Остаток от деления 7 на 3: " . (7 % 3);
?>