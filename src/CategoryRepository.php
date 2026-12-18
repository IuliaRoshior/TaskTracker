
<?php

/**
 * Репозиторий для работы с категориями задач MyDiary.
 * Выполняет SQL-запросы к таблице categories.
 */
class CategoryRepository
{
    private PDO $db;

    /**
     * Конструктор репозитория.
     * @param PDO $db Подключение к базе данных.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Получает все категории из базы данных.
     * @return Category[] Массив объектов Category.
     */
    public function findAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, description
             FROM categories
             ORDER BY name ASC'
        );

        $stmt->execute();
        $categories = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = new Category(
                (int) $row['id'],
                $row['name'],
                $row['description']
            );
        }

        return $categories;
    }

    /**
     * Находит категорию по идентификатору.
     * @param int $id Идентификатор категории.
     * @return Category|null Найденная категория или null.
     */
    public function findById(int $id): ?Category
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, description
             FROM categories
             WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return new Category(
            (int) $row['id'],
            $row['name'],
            $row['description']
        );
    }

    /**
     * Проверяет уникальность названия категории.
     * @param string $name Название категории.
     * @param int|null $exceptId Исключаемая категория при редактировании.
     * @return bool Существует ли другое совпадение.
     */
    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name AND (:skip IS NULL OR id != :id)');
        $stmt->execute([':name' => $name, ':skip' => $exceptId, ':id' => $exceptId]);
        return $stmt->fetch() !== false;
    }

    /**
     * Создаёт новую категорию.
     * @param string $name Название категории.
     * @param string $description Описание категории.
     * @return bool Результат выполнения SQL-запроса.
     */
    public function create(
        string $name,
        string $description = ''
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, description)
             VALUES (:name, :description)'
        );

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description
        ]);
    }

    /**
     * Обновляет существующую категорию.
     * @param int $id Идентификатор категории.
     * @param string $name Новое название.
     * @param string $description Новое описание.
     * @return bool Результат выполнения SQL-запроса.
     */
    public function update(
        int $id,
        string $name,
        string $description
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE categories
             SET name = :name,
                 description = :description
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':description' => $description
        ]);
    }

    /**
     * Удаляет категорию по идентификатору.
     * @param int $id Идентификатор категории.
     * @return bool Результат выполнения SQL-запроса.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM categories WHERE id = :id'
        );

        return $stmt->execute([':id' => $id]);
    }
}
