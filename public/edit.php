<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
$engine = selectedEngine();
$id = requestId($_GET['id'] ?? null);
$task = $repository->findById($id);
if ($task === null) { http_response_code(404); exit('Task not found.'); }
$values = $task->toArray();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePostToken();
    $errors = $service->save($_POST, $task);
    if ($errors === []) {
        $_SESSION['flash'] = 'Task updated successfully.';
        redirectToList($engine);
    }
    $values = $_POST;
    http_response_code(422);
}
$data = [
    'engine' => $engine, 'pageTitle' => 'Edit task', 'csrf' => Csrf::token(),
    'categories' => array_map(static fn(Category $category) => $category->toArray(), $categoryRepository->findAll()),
    'values' => formValues($values), 'errors' => $errors, 'flash' => '', 'id' => $id,
    'action' => 'edit.php?id=' . $id, 'submitLabel' => 'Save changes',
];
(new View(__DIR__ . '/../templates'))->render('edit', $data, $engine);
