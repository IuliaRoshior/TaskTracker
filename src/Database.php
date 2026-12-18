<?php
/** Инкапсулирует создание и настройку подключения PDO. */
final class Database
{
    private PDO $pdo;

    /**
     * Создаёт подключение и включает проверку внешних ключей SQLite.
     * @param array $config Параметры подключения из config.php.
     */
    public function __construct(array $config)
    {
        $this->pdo = new PDO($config['dsn'], null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $stmt = $this->pdo->prepare('PRAGMA foreign_keys = ON');
        $stmt->execute();
    }

    /**
     * Возвращает настроенный объект PDO для внедрения в репозитории.
     * @return PDO Подключение к базе данных.
     */
    public function getConnection(): PDO { return $this->pdo; }
}
