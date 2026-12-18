<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
requirePostToken();
$task = $repository->findById(requestId($_POST['id'] ?? null));
if ($task === null) { http_response_code(404); exit('Task not found.'); }
if ($task->isCompleted()) { $task->uncomplete(); } else { $task->complete(); }
$repository->update($task);
redirectToList(selectedEngine());
