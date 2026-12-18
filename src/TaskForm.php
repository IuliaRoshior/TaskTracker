<?php
/** Подготавливает и проверяет данные создания и редактирования задачи. */
class TaskForm
{
    public function __construct(private ValidatorInterface $validator, private CategoryRepository $categories) {}

    /**
     * Проверяет текстовые поля и существование связанной категории.
     * @param array $data Данные формы или API.
     * @return array Ошибки по именам полей.
     */
    public function validate(array $data): array
    {
        $errors = $this->validator->validate($data);
        $value = $data['category_id'] ?? null;
        if ($value !== null && $value !== '') {
            $id = is_int($value) || is_string($value) ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
            if ($id === false || $this->categories->findById($id) === null) {
                $errors['category_id'] = 'Choose an existing category.';
            }
        }
        return $errors;
    }

    /**
     * Нормализует только уже проверенные данные.
     * @param array $data Проверенные данные.
     * @return array Подготовленные поля задачи.
     */
    public function prepareData(array $data): array
    {
        return [
            'title' => trim($data['title']),
            'description' => trim($data['description'] ?? ''),
            'due_date' => trim($data['due_date']),
            'priority' => $data['priority'] ?? 'medium',
            'category_id' => isset($data['category_id']) && $data['category_id'] !== '' ? (int) $data['category_id'] : null,
        ];
    }
}
