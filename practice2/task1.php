<?php
$login = "shumov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$number = rand(100, 999);
$specials = ["!", "#", "$", "%"];
$char = $specials[rand(0, count($specials) - 1)];

$pass = $part1 . $number . $char;

echo "Пароль: $pass<br>";
echo "Длина: " . mb_strlen($pass) . "<br>";

if (mb_strlen($pass) < 8) {
    $pass .= str_repeat("!", 8 - mb_strlen($pass));
    echo "Дополненный пароль: $pass<br>";
}

$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);
echo "В замаскированном виде: $masked<br>";
?>
