<?php
require_once __DIR__ . '/src/bootstrap.php';
/**
 * Скрипт для миграции базы данных, добавляющий поддержку категорий.
 * Если таблица tasks уже содержит столбец category_id, миграция не выполняется.
 */
$stmt = $db->prepare('PRAGMA table_info(tasks)');
$stmt->execute();
$columns = array_column($stmt->fetchAll(), 'name');
/**
 * Если таблица tasks не существует, выполняем инициализацию базы данных.
 * Если столбец category_id уже существует, миграция уже была применена.
 */
if (!$columns) { require __DIR__ . '/init_db.php'; exit; }
if (in_array('category_id', $columns, true)) { echo "Category migration already applied.\n"; exit; }
$db->beginTransaction();
try {
    $db->exec(file_get_contents(__DIR__ . '/data/migrate_categories.sql'));
    $db->commit();
    echo "Migration completed successfully.\n";
} catch (Throwable $e) {
    $db->rollBack();
    throw $e;
}
