<?php
declare(strict_types=1);

// Keep explicit template links and searches on the list page.
if (in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true) && $_GET === []) {
    header('Location: /dashboard.php', true, 302);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
$engine = selectedEngine();
$data = listContext($repository, $categoryRepository, $engine);
unset($_SESSION['flash']);
(new View(__DIR__ . '/../templates'))->render('list', $data, $engine);
