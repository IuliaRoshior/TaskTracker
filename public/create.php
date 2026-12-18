<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
requirePostToken();
$engine = selectedEngine();
$errors = $service->save($_POST);
if ($errors !== []) {
    http_response_code(422);
    (new View(__DIR__ . '/../templates'))->render('list', listContext($repository, $categoryRepository, $engine, $_POST, $errors), $engine);
    exit;
}
$_SESSION['flash'] = 'Task created successfully.';
redirectToList($engine);
