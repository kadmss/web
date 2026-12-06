<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте константу и присвойте ей значение.
*/
const LAB_NUMBER = 1;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Константы</title>
</head>
<body>
    <h1>Константы</h1>
    <pre><?php
    /*
    ЗАДАНИЕ 2
    - Проверьте, существует ли константа, которую Вы хотите использовать.
    - Выведите значение созданной константы.
    ЗАДАНИЕ 3
    - Используя предопределённые в ядре константы выведите текущую версию PHP.
    - Используя магические константы выведите директорию скрипта.
    */
    if (defined('LAB_NUMBER')) {
        echo 'Номер лабораторной работы: ', LAB_NUMBER, PHP_EOL;
    }
    echo 'Версия PHP: ', PHP_VERSION, PHP_EOL;
    echo 'Директория скрипта: ', htmlspecialchars(__DIR__, ENT_QUOTES, 'UTF-8'), PHP_EOL;
    ?></pre>
</body>
</html>
