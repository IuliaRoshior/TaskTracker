<?php
/**
 * Класс TaskRepository отвечает за взаимодействие с базой данных для операций CRUD (создание, чтение, обновление, удаление) задач в приложении MyDiary.
 * Он использует объект PDO для выполнения SQL-запросов и обеспечивает безопасное взаимодействие
 */
class TaskRepository
{

/**
* @var PDO
* ссылка на объект PDO для работы с базой данных
*/

    private PDO $db;

/**
* Конструктор класса TaskRepository.
* @param PDO $db объект PDO для работы с базой данных
*/
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

/**
 * function create() - создает новую задачу в базе данных.
 * @param Task $task объект задачи
 * @return bool результат операции
 * CRUD — Create     
*/

    public function create(Task $task): bool
    {
/**
 * H:i:s - формат времени (часы:минуты:секунды)
 */
        $now = date('Y-m-d H:i:s');

/**
 * Подготавливает SQL-запрос для вставки новой задачи в таблицу tasks.
 * @param Task $task объект задачи, содержащий данные для вставки
 * @return bool результат выполнения запроса
 * https://www.php.net/manual/ru/pdo.prepare.php
 * $stmt = $this->db->prepare - подготавливает SQL-запрос для выполнения
 */
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (title, description, due_date, priority, completed, created_at, updated_at, completed_at, category_id) 
            VALUES (:title, :description, :due_date, :priority, :completed, :created_at, :updated_at, :completed_at, :category_id)'
        );

/**
 * Выполняет подготовленный SQL-запрос с привязкой параметров.
 * @return bool результат выполнения запроса
 * https://www.php.net/manual/ru/pdostatement.execute.php
 */

        return $stmt->execute([
            ':title' => $task->getTitle(),
            ':description' => $task->getDescription(),
            ':due_date' => $task->getDueDate(),
            ':priority' => $task->getPriority(),
            ':completed' => $task->isCompleted() ? 1 : 0,
            ':created_at' => $task->getCreatedAt() ?? $now,
            ':updated_at' => $task->getUpdatedAt() ?? $now,
            ':completed_at' => $task->getCompletedAt(),
            ':category_id' => $task->getCategoryId(),
        ]);
    }
/**
 * findById() - ищет задачу по её идентификатору в базе данных.
 * @param int $id идентификатор задачи
 * @return Task|null объект задачи, если найден, или null, если не найден
 * PDO::FETCH_ASSOC - возвращает массив с именами столбцов в качестве ключей
 */
    public function findById(int $id): ?Task
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data === false) {
            return null;
        }

        return Task::fromArray($data);
    }

/**
 * findAll() - возвращает все задачи из базы данных.
 * @return Task[] Массив объектов Task.
 * ORDER BY due_date ASC, priority DESC - сортировка по дате выполнения (по возрастанию) и приоритету (по убыванию)
 * PDO::FETCH_ASSOC - возвращает массив с именами столбцов в качестве ключей
 */

    public function findAll():array
    {
        $stmt = $this->db->prepare("SELECT * FROM tasks ORDER BY due_date ASC, CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END, id");
        $stmt->execute();
        $tasks = [];
        while ($data = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[] = Task::fromArray($data);
        }
        return $tasks;
    }

    /**
     * Ищет задачи по названию и описанию.
     * @param string $query Поисковая строка.
     * @return Task[] Найденные задачи.
     */
    public function search(string $query): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE title LIKE :title OR description LIKE :description ORDER BY due_date, id');
        $stmt->execute([':title' => '%' . $query . '%', ':description' => '%' . $query . '%']);
        return array_map([Task::class, 'fromArray'], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

/**
 * update() - обновляет существующую задачу в базе данных.
 * @param Task $task объект задачи с обновленными данными
 * @return bool результат операции
 * UPDATE tasks SET ... WHERE id = :id - обновляет запись в таблице tasks по идентификатору задачи
 */

    public function update(Task $task): bool
    {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            'UPDATE tasks SET title = :title, description = :description, due_date = :due_date, 
            priority = :priority, completed = :completed, updated_at = :updated_at, completed_at = :completed_at, category_id = :category_id 
            WHERE id = :id'
        );

        return $stmt->execute([
            ':title' => $task->getTitle(),
            ':description' => $task->getDescription(),
            ':due_date' => $task->getDueDate(),
            ':priority' => $task->getPriority(),
            ':completed' => $task->isCompleted() ? 1 : 0,
            ':updated_at' => $now,
            ':completed_at' => $task->getCompletedAt(),
            ':category_id' => $task->getCategoryId(),
            ':id' => $task->getId(),
        ]);
    }
    
/**
 * Удаляет задачу из базы данных по идентификатору.
 *
 * @param int $id Идентификатор задачи.
 * @return bool Результат выполнения SQL-запроса.
 */

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }


/**
 * Возвращает количество выполненных задач по месяцам
 * текущего года.
 *
 * @return array Массив из 12 чисел.
 */
public function getMonthlyStats(): array
{
    $months = array_fill(0, 12, 0);

    $stmt = $this->db->prepare(
        "SELECT
            CAST(strftime('%m', completed_at) AS INTEGER) AS month,
            COUNT(*) AS total
         FROM tasks
         WHERE completed = 1
           AND strftime('%Y', completed_at) = :year
         GROUP BY strftime('%m', completed_at)"
    );

    $stmt->execute([
        ':year' => date('Y')
    ]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $months[(int)$row['month'] - 1] = (int)$row['total'];
    }

    return $months;
}


/**
 * Возвращает количество задач по датам выбранного месяца.
 *
 * @param string $month Месяц в формате YYYY-MM.
 * @return array Данные календаря.
 */
public function getCalendar(string $month): array
{
    $stmt = $this->db->prepare(
        "SELECT due_date,
                COUNT(*) AS total,
                SUM(completed) AS completed
         FROM tasks
         WHERE substr(due_date, 1, 7) = :month
         GROUP BY due_date"
    );

    $stmt->execute([':month' => $month]);

    $days = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $days[$row['due_date']] = [
            'total' => (int)$row['total'],
            'completed' => (int)$row['completed']
        ];
    }

    return $days;
}


}