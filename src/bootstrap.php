<?php

// Initialize session before loading application components.
if (session_status() === PHP_SESSION_NONE) {
    if (headers_sent($file, $line)) {
        error_log("Output started in $file on line $line");
        throw new RuntimeException('Headers already sent.');
    }

    if (!session_start()) {
        throw new RuntimeException('Cannot start session.');
    }
}

$config = require __DIR__ . '/../config.php';

date_default_timezone_set($config['timezone']);

// Native PHP autoloader.
spl_autoload_register(static function (string $class): void {
    if (preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $class)) {
        $file = __DIR__ . '/' . $class . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    }
});

// Composer autoloader.
$autoload = __DIR__ . '/../vendor/autoload.php';

if (is_file($autoload)) {
    require_once $autoload;
}

// Database connection.
$db = (new Database($config))->getConnection();

// Repositories.
$repository = new TaskRepository($db);
$categoryRepository = new CategoryRepository($db);

// Services.
$taskForm = new TaskForm(
    new TaskValidator(),
    $categoryRepository
);

$service = new TaskService($repository, $taskForm);