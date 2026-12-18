<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/handler.php';
$engine = selectedEngine();
$data = listContext($repository, $categoryRepository, $engine);
unset($_SESSION['flash']);
(new View(__DIR__ . '/../templates'))->render('list', $data, $engine);
