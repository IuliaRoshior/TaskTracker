<?php
require_once __DIR__ . '/src/bootstrap.php';
// DDL is a trusted static SQL script, not user input.
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Database initialized successfully.\n";
