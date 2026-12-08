<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Хранит данные обычного пользователя.
 */
class User
{
    /**
     * Создаёт пользователя.
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /**
     * Выводит имя и логин пользователя.
     * @return void
     */
    public function showInfo(): void
    {
        echo 'Имя: ', htmlspecialchars($this->name), PHP_EOL;
        echo 'Логин: ', htmlspecialchars($this->login), PHP_EOL;
    }

    /**
     * Сообщает об удалении объекта пользователя.
     */
    public function __destruct()
    {
        echo 'пользователь ', htmlspecialchars($this->login), ' удален', PHP_EOL;
    }
}
