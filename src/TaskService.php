<?php
/** Бизнес-логика задач: общая валидация и сохранение через репозиторий. */
final class TaskService
{
    public function __construct(private TaskRepository $repository, private TaskForm $form) {}

    /**
     * Создаёт задачу или изменяет существующую, возвращая ошибки валидации.
     * @param array $data Данные задачи.
     * @param Task|null $task Существующая задача при редактировании.
     * @return array Ошибки; пустой массив означает успешное сохранение.
     */
    public function save(array $data, ?Task $task = null): array
    {
        $errors = $this->form->validate($data);
        if ($errors !== []) { return $errors; }
        $data = $this->form->prepareData($data);
        if ($task === null) {
            $task = Task::fromArray(['id' => 0] + $data);
            $this->repository->create($task);
        } else {
            $task->setTitle($data['title']);
            $task->setDescription($data['description']);
            $task->setDueDate($data['due_date']);
            $task->setPriority($data['priority']);
            $task->setCategoryId($data['category_id']);
            $this->repository->update($task);
        }
        return [];
    }
}
