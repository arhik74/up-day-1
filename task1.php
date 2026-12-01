<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = ($rub / $usdRate) * 0.98;
$eur = ($rub / $eurRate) * 0.98;

echo "$rub руб = " . round($usd, 2) . " долларов<br>";
echo "$rub руб = " . round($eur, 2) . " евро<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена";
}
?>