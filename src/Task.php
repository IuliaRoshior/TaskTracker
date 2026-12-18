<?php
/**
 * Класс, представляющий задачу пользователя в приложении MyDiary.
 */
class Task
{
    /**
     * Уникальный идентификатор задачи.
     * @var int
     */
    private readonly int $id;

    /** @var int|null Идентификатор категории. */
    private ?int $categoryId;

    /**
     * Название задачи.
     * @var string
     */
    private string $title;

    /**
     * Описание задачи.
     * @var string
     */
    private string $description;

    /**
     * Срок выполнения задачи в формате ГГГГ-ММ-ДД.
     * @var string
     */
    private string $dueDate;

    /**
     * Приоритет задачи: low, medium или high.
     * @var string
     */
    private string $priority;

    /**
     * Статус выполнения задачи.
     * @var bool
     */
    private bool $completed;

    /**
     * Дата и время создания задачи.
     * @var string|null
     */
    private ?string $createdAt;

    /**
     * Дата и время последнего изменения задачи.
     * @var string|null
     */
    private ?string $updatedAt;

    /**
     * Дата и время выполнения задачи.
     * @var string|null
     */
    private ?string $completedAt;

    /**
     * Конструктор класса Task.
     *
     * @param int $id Уникальный идентификатор задачи.
     * @param string $title Название задачи.
     * @param string $description Описание задачи.
     * @param string $dueDate Срок выполнения задачи.
     * @param string $priority Приоритет задачи.
     * @param bool $completed Статус выполнения.
     * @param string|null $createdAt Дата создания.
     * @param string|null $updatedAt Дата изменения.
     * @param string|null $completedAt Дата выполнения.
     * @param int|null $categoryId Идентификатор категории.
     */
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $dueDate,
        string $priority = 'medium',
        bool $completed = false,
        ?string $createdAt = null,
        ?string $updatedAt = null,
        ?string $completedAt = null,
        ?int $categoryId = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->dueDate = $dueDate;
        $this->priority = $priority;
        $this->completed = $completed;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->completedAt = $completedAt;
        $this->categoryId = $categoryId;
    }

    /**
     * Возвращает идентификатор задачи.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Возвращает категорию задачи.
     * @return int|null
     */
    public function getCategoryId(): ?int { return $this->categoryId; }

    /**
     * Назначает категорию задачи.
     * @param int|null $categoryId Идентификатор категории.
     * @return void
     */
    public function setCategoryId(?int $categoryId): void { $this->categoryId = $categoryId; }

    /**
     * Возвращает название задачи.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Возвращает описание задачи.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Возвращает срок выполнения задачи.
     *
     * @return string
     */
    public function getDueDate(): string
    {
        return $this->dueDate;
    }

    /**
     * Возвращает приоритет задачи.
     *
     * @return string
     */
    public function getPriority(): string
    {
        return $this->priority;
    }

    /**
     * Проверяет, выполнена ли задача.
     *
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->completed;
    }

    /**
     * Возвращает дату и время создания задачи.
     *
     * @return string|null
     */
    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    /**
     * Возвращает дату и время последнего изменения задачи.
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    /**
     * Возвращает дату и время выполнения задачи.
     *
     * @return string|null
     */
    public function getCompletedAt(): ?string
    {
        return $this->completedAt;
    }

    /**
     * Изменяет название задачи.
     *
     * @param string $title Новое название задачи.
     * @return void
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * Изменяет описание задачи.
     *
     * @param string $description Новое описание.
     * @return void
     */
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    /**
     * Изменяет срок выполнения задачи.
     *
     * @param string $dueDate Новый срок выполнения.
     * @return void
     */
    public function setDueDate(string $dueDate): void
    {
        $this->dueDate = $dueDate;
    }

    /**
     * Изменяет приоритет задачи.
     *
     * @param string $priority Новый приоритет.
     * @return void
     */
    public function setPriority(string $priority): void
    {
        $this->priority = $priority;
    }

    /**
     * Отмечает задачу как выполненную.
     * Устанавливает текущую дату и время выполнения.
     *
     * @return void
     */
    public function complete(): void
    {
        $this->completed = true;
        $this->completedAt = date('Y-m-d H:i:s');
    }

    /**
     * Отмечает задачу как невыполненную.
     * Сбрасывает дату и время выполнения.
     *
     * @return void
     */
    public function uncomplete(): void
    {
        $this->completed = false;
        $this->completedAt = null;
    }

    /**
     * Преобразует объект Task в ассоциативный массив.
     *
     * @return array Массив данных задачи.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->dueDate,
            'priority' => $this->priority,
            'completed' => $this->completed,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'completed_at' => $this->completedAt,
            'category_id' => $this->categoryId
        ];
    }

    /**
     * Создаёт объект Task из ассоциативного массива.
     *
     * @param array $data Массив с данными задачи.
     * @return Task Созданный объект задачи.
     */
    public static function fromArray(array $data): Task
    {
        return new Task(
            $data['id'],
            $data['title'],
            $data['description'] ?? '',
            $data['due_date'],
            $data['priority'] ?? 'medium',
            (bool)($data['completed'] ?? false),
            $data['created_at'] ?? null,
            $data['updated_at'] ?? null,
            $data['completed_at'] ?? null,
            isset($data['category_id']) ? (int) $data['category_id'] : null
        );
    }
}
