<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
requirePostToken();
$id = requestId($_POST['id'] ?? null);
if ($repository->findById($id) === null) { http_response_code(404); exit('Task not found.'); }
$repository->delete($id);
$_SESSION['flash'] = 'Task deleted successfully.';
redirectToList(selectedEngine());
