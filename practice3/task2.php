<?php
$error = '';
$accepted = false;
$fio = '';
$age = '';
$lang = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = trim($_POST['fio'] ?? '');
    $age = $_POST['age'] ?? '';
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);

    if ($fio === '') {
        $error = 'Заполните ФИО.';
    } elseif ($age === '' || (int)$age < 14) {
        $error = 'Возраст должен быть не меньше 14 лет.';
    } elseif ($lang === '') {
        $error = 'Выберите язык программирования.';
    } elseif (!$agree) {
        $error = 'Без согласия анкета не принимается.';
    } else {
        $accepted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>

<h1>Анкета абитуриента</h1>

<?php if ($error !== ''): ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<form method="POST">
    <p>ФИО: <input type="text" name="fio" value="<?= htmlspecialchars($fio) ?>"></p>
    <p>Возраст: <input type="number" name="age" value="<?= htmlspecialchars($age) ?>"></p>
    <p>Любимый язык:
        <select name="lang">
            <option value="">-- выберите --</option>
            <option value="PHP" <?= ($lang === 'PHP') ? 'selected' : '' ?>>PHP</option>
            <option value="Python" <?= ($lang === 'Python') ? 'selected' : '' ?>>Python</option>
            <option value="JavaScript" <?= ($lang === 'JavaScript') ? 'selected' : '' ?>>JavaScript</option>
            <option value="C++" <?= ($lang === 'C++') ? 'selected' : '' ?>>C++</option>
        </select>
    </p>
    <p><label><input type="checkbox" name="agree"> Согласен на обработку данных</label></p>
    <button type="submit">Отправить</button>
</form>

<?php if ($accepted): ?>
    <div style="border:1px solid #333; padding:12px; max-width:380px;">
        <h3>Анкета принята!</h3>
        <p>Имя: <?= htmlspecialchars($fio) ?></p>
        <p>Возраст: <?= htmlspecialchars($age) ?></p>
        <p>Любимый язык: <?= htmlspecialchars($lang) ?></p>
        <?php if ($lang === 'PHP'): ?>
            <p><strong>Отличный выбор!</strong></p>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>