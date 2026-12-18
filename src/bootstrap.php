<?php
$config = require __DIR__ . '/../config.php';
date_default_timezone_set($config['timezone']);
// Автозагрузка работает и без Composer для нативного варианта.
spl_autoload_register(static function (string $class): void {
    if (preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $class)) {
        $file = __DIR__ . '/' . $class . '.php';
        if (is_file($file)) { require_once $file; }
    }
});
$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) { require_once $autoload; }
$db = (new Database($config))->getConnection();
$repository = new TaskRepository($db);
$categoryRepository = new CategoryRepository($db);
$taskForm = new TaskForm(new TaskValidator(), $categoryRepository);
$service = new TaskService($repository, $taskForm);
