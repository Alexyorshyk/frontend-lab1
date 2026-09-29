<?php
// Лабораторна робота № 1. Ознайомлення із синтаксисом PHP.
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота № 1</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 20px; line-height: 1.6; }
        section { border-bottom: 1px solid #ccc; padding: 12px 0; }
        h1, h2 { color: #1f4e79; }
        pre { background: #f4f4f4; padding: 12px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Лабораторна робота № 1</h1>
    <p><strong>Тема:</strong> Ознайомлення із синтаксисом PHP</p>

    <section>
        <h2>1. Створення базового PHP-скрипта</h2>
        <?php
        // Команда echo виводить заданий текст на веб-сторінку.
        echo "Hello, World!";
        // Крапка з комою завершує PHP-інструкцію.
        ?>
    </section>

    <section>
        <h2>2. Змінні та типи даних</h2>
        <?php
        // Оголошення змінної рядкового типу.
        $text = "Приклад рядка";
        // Оголошення змінної цілого типу.
        $integer = 25;
        // Оголошення змінної типу float.
        $float = 3.14;
        // Оголошення змінної логічного типу.
        $boolean = true;

        echo "Рядок: " . $text . "<br>";
        echo "Ціле число: " . $integer . "<br>";
        echo "Число з плаваючою комою: " . $float . "<br>";
        echo "Булеве значення: " . ($boolean ? "true" : "false") . "<br>";

        echo "<h3>Типи змінних:</h3><pre>";
        var_dump($text);
        var_dump($integer);
        var_dump($float);
        var_dump($boolean);
        echo "</pre>";
        ?>
    </section>

    <section>
        <h2>3. Конкатенація рядків</h2>
        <?php
        $firstPart = "Мова PHP ";
        $secondPart = "виконується на сервері.";
        $combinedText = $firstPart . $secondPart;
        echo $combinedText;
        ?>
    </section>

    <section>
        <h2>4. Умовні конструкції</h2>
        <?php
        $number = 17;

        if ($number % 2 === 0) {
            echo "Число $number є парним.";
        } else {
            echo "Число $number є непарним.";
        }
        ?>
    </section>

    <section>
        <h2>5. Цикли</h2>
        <h3>Цикл for: числа від 1 до 10</h3>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo $i . ($i < 10 ? ", " : "");
        }
        ?>

        <h3>Цикл while: числа від 10 до 1</h3>
        <?php
        $i = 10;
        while ($i >= 1) {
            echo $i . ($i > 1 ? ", " : "");
            $i--;
        }
        ?>
    </section>

    <section>
        <h2>6. Масиви</h2>
        <?php
        $student = [
            "ім'я" => "Олександр",
            "прізвище" => "Пономаренко",
            "вік" => 20,
            "спеціальність" => "Інформаційні технології"
        ];

        echo "<h3>Початковий масив:</h3><ul>";
        foreach ($student as $key => $value) {
            echo "<li><strong>" . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . ":</strong> "
                . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . "</li>";
        }
        echo "</ul>";

        $student["середній бал"] = 4.7;

        echo "<h3>Оновлений масив:</h3><ul>";
        foreach ($student as $key => $value) {
            echo "<li><strong>" . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . ":</strong> "
                . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . "</li>";
        }
        echo "</ul>";
        ?>
    </section>

    <p><a href="index.html">Перейти до завдання 7: робота з формою</a></p>
</body>
</html>
