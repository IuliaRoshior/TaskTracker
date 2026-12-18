
<?php

class TaskValidator implements ValidatorInterface
{
    /**
     * Валидирует данные задачи.
     *
     * @param array $data Данные задачи для валидации.
     * @return array Массив ошибок валидации. Пустой массив, если ошибок нет.
     */
    public function validate(array $data): array
    {
        $errors = [];

    /**
     * Валидация заголовка задачи.
     * Заголовок не должен быть пустым и не должен превышать 120 символов
     */
        if (!isset($data['title']) || !is_string($data['title']) ||
            trim($data['title']) === '') {
            $errors['title'] = 'Task title cannot be empty.';
        } elseif (mb_strlen(trim($data['title'])) > 120) {
            $errors['title'] = 'Task title cannot exceed 120 characters.';
        }

    /**
     * Валидация описания задачи.
     * Описание должно быть текстом не более 1000 символов (если указано)
     */
        if (array_key_exists('description', $data) &&
            (!is_string($data['description']) ||
             mb_strlen($data['description']) > 1000)) {
            $errors['description'] = 'Task description must be text of at most 1000 characters.';
        }
    /**
     * Валидация даты выполнения задачи.
     * Дата должна быть в формате YYYY-MM-DD и существовать в календаре
     */
        if (!isset($data['due_date']) ||
            !is_string($data['due_date']) ||
            trim($data['due_date']) === '') {
            $errors['due_date'] = 'Task due date cannot be empty.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['due_date'])) {
            $errors['due_date'] = 'Date must be in YYYY-MM-DD format.';
        } else {
            [$year, $month, $day] = explode('-', $data['due_date']);

            if (!checkdate((int)$month, (int)$day, (int)$year)) {
                $errors['due_date'] = 'The specified date does not exist.';
            }
        }

    /**
     * Валидация приоритета задачи.
     * Приоритет должен быть 'low', 'medium' или 'high'
     */
        if (array_key_exists('priority', $data) &&
            !in_array($data['priority'], ['low', 'medium', 'high'], true)) {
            $errors['priority'] = 'Priority must be low, medium or high.';
        }

    /**
     * Валидация статуса выполнения задачи.
     * Статус должен быть boolean
     */
        if (array_key_exists('completed', $data) &&
            !is_bool($data['completed'])) {
            $errors['completed'] = 'Completed must be true or false.';
        }
    
        return $errors;
    }
}
