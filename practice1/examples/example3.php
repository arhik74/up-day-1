<?php
$points = 78;

if ($points >= 90) {
    $grade = "5 (отлично)";
} elseif ($points >= 90) {
    $grade = "4 (хорошо)";
} elseif ($points >= 45) {
    $grade = "3 (удовлетворительно)";
} else {
    $grade = "2 (неудовлетворительно)";
}

echo "Баллы: $points. Оценка: $grade";
?>