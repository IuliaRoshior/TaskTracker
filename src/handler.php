<?php
/** Общие функции HTTP-слоя; шаблоны не обращаются к суперглобальным переменным. */
function selectedEngine(): string
{
    $value = $_POST['view'] ?? $_GET['view'] ?? 'native';
    return $value === 'twig' ? 'twig' : 'native';
}
function requestId(mixed $value): int
{
    $id = is_string($value) || is_int($value) ? filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
    if ($id === false) { http_response_code(400); exit('Invalid task ID.'); }
    return $id;
}
function requirePostToken(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); http_response_code(405); exit('POST required.'); }
    if (!Csrf::valid($_POST['csrf_token'] ?? null)) { http_response_code(403); exit('Invalid CSRF token.'); }
}
function redirectToList(string $engine): never
{
    header('Location: index.php' . ($engine === 'twig' ? '?view=twig' : ''), true, 303);
    exit;
}
function formValues(array $source): array
{
    $result = [];
    foreach (['title' => '', 'description' => '', 'due_date' => '', 'priority' => 'medium', 'category_id' => ''] as $field => $default) {
        $value = $source[$field] ?? $default;
        $result[$field] = is_string($value) || is_int($value) ? (string) $value : $default;
    }
    return $result;
}
function listContext(TaskRepository $repository, CategoryRepository $categoryRepository, string $engine, array $values = [], array $errors = []): array
{
    $query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $tasks = $query === '' ? $repository->findAll() : $repository->search($query);
    $categories = array_map(static fn(Category $category) => $category->toArray(), $categoryRepository->findAll());
    $names = array_column($categories, 'name', 'id');
    $rows = array_map(static function (Task $task) use ($names): array {
        return $task->toArray() + ['category_name' => $names[$task->getCategoryId()] ?? 'Uncategorized'];
    }, $tasks);
    return ['engine' => $engine, 'pageTitle' => 'Your tasks', 'csrf' => Csrf::token(), 'categories' => $categories, 'tasks' => $rows, 'values' => formValues($values), 'errors' => $errors, 'query' => $query, 'action' => 'create.php', 'submitLabel' => 'Create task', 'flash' => $_SESSION['flash'] ?? ''];
}
