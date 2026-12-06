<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте переменную $name и присвойте ей значение содержащее Ваше имя, например 'Иван'(обязательно в одинарных кавычках!).
- Создайте переменную $age и присвойте ей значение содержащее Ваш возраст, например 20.
*/
$name = 'Даниил';
$age = 20;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Переменные и вывод</title>
</head>
<body>
    <h1>Переменные и вывод</h1>
    <pre><?php
    /*
    ЗАДАНИЕ 2
    - Выведите с помощью echo фразу "Меня зовут: $name", например: 'Меня зовут: Иван'.
    - Выведите фразу "Мне $age лет", например: 'Мне 20 лет'.
    - Выведите информацию о типе переменных $name и $age.
    - Удалите переменные $name и $age.
    - Измените код так, чтобы каждая фраза начиналась с новой строки.
    - Изолируйте код PHP от HTML-разметки.
    */
    echo "Меня зовут: $name", PHP_EOL;
    echo "Мне $age лет", PHP_EOL;
    echo 'Тип переменной $name: ', gettype($name), PHP_EOL;
    echo 'Тип переменной $age: ', gettype($age), PHP_EOL;
    unset($name, $age);
    ?></pre>
</body>
</html>
