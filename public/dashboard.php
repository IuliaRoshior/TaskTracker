<?php
require_once __DIR__ . '/../src/bootstrap.php';
$csrf = Csrf::token();
$categories = array_map(static fn(Category $category) => $category->toArray(), $categoryRepository->findAll());
$created = ($_GET['created'] ?? '') === '1';
$formError = ($_GET['created'] ?? '') === '0' && is_string($_GET['message'] ?? null) ? $_GET['message'] : '';
$escape = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require __DIR__ . '/../templates/native/dashboard.php';
