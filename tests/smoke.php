<?php
// Здесь мы выполняем автозагрузку классов и подключаем необходимые файлы для тестирования.
require_once __DIR__ . '/../src/Database.php';
/**
 * Автозагрузка классов из директории src.
 */
spl_autoload_register(static function (string $class): void {
    if (preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $class) && is_file(__DIR__ . '/../src/' . $class . '.php')) {
        require_once __DIR__ . '/../src/' . $class . '.php';
    }
});
/**
 * Подключение автозагрузчика Composer, если он существует.
 */
$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) { require_once $autoload; }
function check(bool $ok, string $label): void {
    if (!$ok) { throw new RuntimeException('FAIL: ' . $label); }
    echo 'OK: ' . $label . PHP_EOL;
}
/**
 * Создание базы данных в памяти и инициализация репозиториев.
 */
$db = (new Database(['dsn' => 'sqlite::memory:']))->getConnection();
$db->exec(file_get_contents(__DIR__ . '/../schema.sql'));
$repository = new TaskRepository($db);
$categories = new CategoryRepository($db);
$service = new TaskService($repository, new TaskForm(new TaskValidator(), $categories));
$data = ['title' => '<script>alert(1)</script>', 'description' => 'SQL test', 'due_date' => '2026-12-20', 'priority' => 'high', 'category_id' => 1];
check($service->save(['title' => '', 'due_date' => '2026-02-30']) !== [], 'server validation');
check($service->save(array_replace($data, ['category_id' => 999])) !== [], 'invalid category rejected');
check($service->save($data) === [], 'create');
$id = (int)$db->lastInsertId();
$task = $repository->findById($id);
check($task !== null && $task->getCategoryId() === 1, 'read and relation');
check(count($repository->findAll()) === 1, 'list');
check(count($repository->search('SQL')) === 1, 'search');
$context = ['engine' => 'native', 'pageTitle' => 'Tasks', 'csrf' => 'test', 'categories' => [], 'tasks' => [$task->toArray() + ['category_name' => 'General']], 'values' => ['title' => '', 'description' => '', 'due_date' => '', 'priority' => 'medium', 'category_id' => ''], 'errors' => [], 'query' => '', 'action' => 'create.php', 'submitLabel' => 'Create task', 'flash' => ''];
$view = new View(__DIR__ . '/../templates');
/**
 * Проверка корректности отображения списка задач и защиты от XSS.
 */
foreach (['native', 'twig'] as $engine) {
    if ($engine === 'twig' && !class_exists(\Twig\Environment::class)) { echo "SKIP: Twig not installed\n"; continue; }
    $context['engine'] = $engine;
    ob_start(); $view->render('list', $context, $engine); $html = ob_get_clean();
    check(str_contains($html, '&lt;script&gt;') && !str_contains($html, '<script>alert(1)</script>'), $engine . ' XSS escaping');
    check(str_contains($html, 'High priority'), $engine . ' priority label');
    check(str_contains($html, 'delete.php') && str_contains($html, 'edit.php?id='), $engine . ' CRUD actions');
}
check($service->save(array_replace($data, ['title' => 'Updated']), $task) === [], 'update');
check($repository->findById($id)->getTitle() === 'Updated', 'updated title');
$task->complete(); $repository->update($task);
check($repository->findById($id)->isCompleted(), 'completed status');
$categories->delete(1);
check($repository->findById($id)->getCategoryId() === null, 'foreign key ON DELETE SET NULL');
$repository->delete($id);
check($repository->findById($id) === null, 'delete');
echo "Smoke tests passed.\n";
