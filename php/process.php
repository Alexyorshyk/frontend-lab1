<?php
// Перевіряємо, що сторінку відкрито після надсилання форми методом POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Отримуємо значення та видаляємо пробіли на початку і в кінці.
$firstName = isset($_POST["first_name"]) && is_string($_POST["first_name"])
    ? trim($_POST["first_name"])
    : "";
$lastName = isset($_POST["last_name"]) && is_string($_POST["last_name"])
    ? trim($_POST["last_name"])
    : "";

$errors = [];

// Перевіряємо поля на порожні значення.
if ($firstName === "") {
    $errors[] = "Поле «Ім'я» не може бути порожнім.";
}
if ($lastName === "") {
    $errors[] = "Поле «Прізвище» не може бути порожнім.";
}

// Дозволяємо літери Unicode, апостроф, дефіс і пробіл.
$namePattern = "/^[\p{L}'’\- ]+$/u";
if ($firstName !== "" && !preg_match($namePattern, $firstName)) {
    $errors[] = "Ім'я містить недопустимі символи.";
}
if ($lastName !== "" && !preg_match($namePattern, $lastName)) {
    $errors[] = "Прізвище містить недопустимі символи.";
}

// Обмежуємо довжину отриманих значень.
if (mb_strlen($firstName) > 50 || mb_strlen($lastName) > 50) {
    $errors[] = "Ім'я та прізвище мають містити не більше 50 символів.";
}

// Екрануємо дані перед виведенням у HTML.
$safeFirstName = htmlspecialchars($firstName, ENT_QUOTES, "UTF-8");
$safeLastName = htmlspecialchars($lastName, ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат обробки форми</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .success { padding: 15px; background: #e8f5e9; border: 1px solid #2e7d32; }
        .error { padding: 15px; background: #ffebee; border: 1px solid #c62828; }
    </style>
</head>
<body>
    <h1>Результат</h1>

    <?php if (count($errors) > 0): ?>
        <div class="error">
            <p><strong>Виявлено помилки:</strong></p>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="index.html">Повернутися до форми</a></p>
    <?php else: ?>
        <div class="success">
            <p>Вітаємо, <?= $safeFirstName ?> <?= $safeLastName ?>!</p>
            <p>Дані форми успішно отримано та перевірено.</p>
        </div>
        <p><a href="index.html">Заповнити форму ще раз</a></p>
    <?php endif; ?>
</body>
</html>
