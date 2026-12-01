<?php
$n = isset($_GET['n']) ? (int)$_GET['n'] : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>

<h1>Генератор таблицы умножения</h1>

<form method="GET">
    <select name="n">
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
        <option value="7">7</option>
        <option value="8">8</option>
        <option value="9">9</option>
    </select>
    <button type="submit">Показать</button>
</form>

<?php if ($n !== null && $n >= 2 && $n <= 9): ?>

    <h2>Таблица умножения на <?= $n ?></h2>
    <table border="1" cellpadding="6">
    <?php for ($i = 1; $i <= 10; $i++):
        $res = $n * $i;
        $bg = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';
    ?>
        <tr<?= $bg ?>>
            <td><?= $n ?> × <?= $i ?></td>
            <td><?= $res ?></td>
        </tr>
    <?php endfor; ?>
    </table>

<?php else: ?>
    <p><em>Выберите число и нажмите "Показать"</em></p>
<?php endif; ?>

</body>
</html>