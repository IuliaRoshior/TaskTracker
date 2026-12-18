<?php
require_once __DIR__ . '/src/bootstrap.php';
foreach (["SELECT name FROM sqlite_master WHERE type = 'table'", 'PRAGMA foreign_key_list(tasks)', 'PRAGMA foreign_key_check', 'PRAGMA foreign_keys'] as $sql) {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    echo $sql . PHP_EOL;
    print_r($stmt->fetchAll());
}
