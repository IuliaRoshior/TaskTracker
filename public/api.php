<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/**
 * API для взаимодействия MyDiary с сервером.
 */

header('Content-Type: application/json; charset=utf-8');

set_exception_handler(static function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode(['error' => 'Unable to process request.']);
});
require_once __DIR__ . '/../src/bootstrap.php';

/**
 * Получает путь и метод запроса из глобального массива $_SERVER.
 * @var string $path путь запроса
 * @var string $method метод запроса
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];


/**
 * Проверка CSRF-токена для запросов,
 * изменяющих данные приложения.
 */
if (
    str_starts_with($path, '/api/') &&
    in_array($method, ['POST', 'PATCH', 'PUT', 'DELETE'], true)
) {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!Csrf::valid($token)) {
        http_response_code(403);

        echo json_encode([
            'error' => 'Invalid or missing CSRF token'
        ]);

        exit;
    }
}

/**
 * Обрабатывает запросы к API.
 * В зависимости от пути и метода запроса выполняются различные действия.
 * Если путь и метод запроса не соответствуют ни одному из условий, возвращается ошибка 404.
 */
if ($path === '/api/stats' && $method === 'GET') {
    $stats = [
        'monthly_completed' => $repository->getMonthlyStats()
    ];

    echo json_encode($stats);
    exit;
}
/**
 * Обрабатывает запросы к API для получения календаря задач.
 * Если путь и метод запроса соответствуют условиям, возвращается массив дней с задачами.
 * Если месяц указан некорректно, возвращается ошибка 400.
 */
if ($path === '/api/calendar' && $method === 'GET') {
    $month = $_GET['month'] ?? date('Y-m');

    if (!is_string($month) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid month']);
        exit;
    }

    $days = $repository->getCalendar($month);

    echo json_encode(['days' => $days]);
    exit;
}


/**
    * Обрабатывает запросы к API для обновления задачи.
    * Если путь и метод запроса соответствуют условиям, обновляется задача с указанным идентификатором.
    * Если задача не найдена, возвращается ошибка 404.
    * Если данные запроса некорректны, возвращается ошибка 400 или 422.
 */
if (preg_match('#^/api/tasks/([1-9][0-9]*)$#', $path, $matches)) {
    $id = (int) $matches[1];

    if ($method === 'GET') {
        $task = $repository->findById($id);
        if ($task === null) { http_response_code(404); echo json_encode(['error' => 'Task not found']); exit; }
        echo json_encode(['task' => $task->toArray()]); exit;
    }
    if ($method === 'PATCH') {

        // 1. Ищем задачу в базе данных.
        $task = $repository->findById($id);

        if ($task === null) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            exit;
        }

        // 2. Получаем JSON из запроса.
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($data) || array_is_list($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON object']);
            exit;
        }

        // 3. Проверяем переданные поля.

        $allowedFields = [
            'title',
            'description',
            'due_date',
            'priority',
            'completed',
            'category_id'
        ];

        foreach (array_keys($data) as $field) {
            if (!in_array($field, $allowedFields, true)) {
                http_response_code(422);
                echo json_encode(['error' => 'Unknown field: ' . $field]);
                exit;
            }
        }

        if ($data === []) {
            http_response_code(422);
            echo json_encode(['error' => 'No fields to update']);
            exit;
        }

        // Объединяем существующие данные с новыми.
        // Это позволяет PATCH изменять только одно поле.
        $updatedData = array_merge(
            [
                'title' => $task->getTitle(),
                'description' => $task->getDescription(),
                'due_date' => $task->getDueDate(),
                'priority' => $task->getPriority(),
                'completed' => $task->isCompleted(),
                'category_id' => $task->getCategoryId()
            ],
            $data
        );

        $errors = $taskForm->validate($updatedData);

        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode(['errors' => $errors]);
            exit;
        }

        // 4. Изменяем поля задачи, если они были переданы.
        if (array_key_exists('title', $data)) {
            $task->setTitle(trim($data['title']));
        }

        if (array_key_exists('description', $data)) {
            $task->setDescription(trim($data['description']));
        }

        if (array_key_exists('due_date', $data)) {
            $task->setDueDate($data['due_date']);
        }

        if (array_key_exists('priority', $data)) {
            $task->setPriority($data['priority']);
        }

        if (array_key_exists('category_id', $data)) {
            $task->setCategoryId($data['category_id'] === null || $data['category_id'] === '' ? null : (int) $data['category_id']);
        }

        // 5. Изменяем статус выполнения.
        if (array_key_exists('completed', $data)) {
            if ($data['completed'] === true) {
                if (!$task->isCompleted()) { $task->complete(); }
            } else {
                $task->uncomplete();
            }
        }

        // 6. Сохраняем изменения в SQLite.
        $repository->update($task);

        // 7. Возвращаем результат в JavaScript.
        echo json_encode([
            'message' => 'Task updated successfully',
            'task' => $task->toArray()
        ]);

        exit;
    }
    /**
 * Удаление задачи по идентификатору.
 * DELETE /api/tasks/{id}
 */
if ($method === 'DELETE') {
    $task = $repository->findById($id);

    if ($task === null) {
        http_response_code(404);

        echo json_encode([
            'error' => 'Task not found'
        ]);

        exit;
    }

    $repository->delete($id);

    http_response_code(204);
    exit;
}

}


/**
 * Обрабатывает запросы к API для получения списка задач.
 * Если путь и метод запроса соответствуют условиям, возвращается массив задач.
 * Если указан параметр date, возвращаются только задачи с указанной датой.
 */
if ($path === '/api/tasks' && $method === 'GET') {
    $tasks = $repository->findAll();
    if (isset($_GET['status'])) {
    $status = $_GET['status'];

    if ($status === 'completed') {
        $tasks = array_filter(
            $tasks,
            fn(Task $task) => $task->isCompleted()
        );
    } elseif ($status === 'active') {
        $tasks = array_filter(
            $tasks,
            fn(Task $task) => !$task->isCompleted()
        );
    }
}
    if (isset($_GET['date'])) {
    $selectedDate = $_GET['date'];

    $tasks = array_filter($tasks, function (Task $task) use ($selectedDate) {
        return $task->getDueDate() === $selectedDate;
    });
}

    $result = [];

/**
 * Фильтрует задачи по строке поиска.
 */    
    if (is_string($_GET['q'] ?? null) && trim($_GET['q']) !== '') {
    $query = trim($_GET['q']);

    $tasks = array_filter(
        $tasks,
        function (Task $task) use ($query) {
            return mb_stripos($task->getTitle(), $query) !== false
                || mb_stripos($task->getDescription(), $query) !== false;
        }
    );
}

    foreach ($tasks as $task) {
        $result[] = $task->toArray();
    }

    echo json_encode(['tasks' => $result]);
    exit;
}
/**
 * Обрабатывает запросы к API для создания новой задачи.
 * Если путь и метод запроса соответствуют условиям, создается новая задача.
 * Если данные запроса некорректны, возвращается ошибка 400 или 422.
 */
if ($path === '/api/tasks' && $method === 'POST') {

    $payload = json_decode(file_get_contents('php://input'));
    if (!is_object($payload)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON object']);
        exit;
    }

    $data = (array) $payload;
    // Reject missing, empty and invisible-only names before saving.
    $title = $data['title'] ?? null;
    if (!is_string($title) || preg_match('/[^\p{Z}\p{C}\s]/u', $title) !== 1) {
        http_response_code(422);
        echo json_encode(['errors' => ['title' => 'Task title cannot be empty.']]);
        exit;
    }

    $errors = $service->save($data);
    if ($errors !== []) {
        http_response_code(422);
        echo json_encode(['errors' => $errors]);
        exit;
    }

    $id = (int) $db->lastInsertId();
    if ($id < 1 || $repository->findById($id) === null) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not confirm task creation. Refresh the list before retrying.']);
        exit;
    }

    http_response_code(201);
    echo json_encode(['message' => 'Task created successfully', 'id' => $id]);
    exit;
}

/**
 * Получение списка категорий.
 * GET /api/categories
 */
if ($path === '/api/categories' && $method === 'GET') {

    $categories = $categoryRepository->findAll();

    $result = [];

    foreach ($categories as $category) {
        $result[] = $category->toArray();
    }

    echo json_encode(['categories' => $result]);
    exit;
}


/**
 * Создание новой категории.
 * POST /api/categories
 */
if ($path === '/api/categories' && $method === 'POST') {

    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($data) || array_is_list($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON object']);
        exit;
    }

    $name = $data['name'] ?? null;
    $description = $data['description'] ?? '';

    if (
        !is_string($name) ||
        trim($name) === '' ||
        mb_strlen(trim($name)) > 100 ||
        !is_string($description)
    ) {
        http_response_code(422);
        echo json_encode([
            'error' => 'Invalid category data'
        ]);
        exit;
    }

    $name = trim($name);
    $description = trim($description);

    // Проверяем уникальность названия категории.
    if ($categoryRepository->nameExists($name)) {
        http_response_code(409);
        echo json_encode([
            'error' => 'Category already exists'
        ]);
        exit;
    }

    $categoryRepository->create($name, $description);

    http_response_code(201);

    echo json_encode([
        'message' => 'Category created successfully',
        'id' => (int) $db->lastInsertId()
    ]);

    exit;
}


/**
 * Работа с категорией по идентификатору.
 * GET, PATCH, DELETE /api/categories/{id}
 */
if (preg_match('#^/api/categories/([1-9][0-9]*)$#', $path, $matches)) {

    $id = (int) $matches[1];

    $category = $categoryRepository->findById($id);

    if ($category === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Category not found']);
        exit;
    }

    // Получение конкретной категории.
    if ($method === 'GET') {
        echo json_encode([
            'category' => $category->toArray()
        ]);
        exit;
    }

    // Редактирование категории.
    if ($method === 'PATCH') {

        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($data) || array_is_list($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON object']);
            exit;
        }

        if (array_diff(array_keys($data), ['name', 'description'])) {
            http_response_code(422);
            echo json_encode(['error' => 'Unknown category field']);
            exit;
        }

        if ($data === []) {
            http_response_code(422);
            echo json_encode(['error' => 'No fields to update']);
            exit;
        }

        $name = $data['name'] ?? $category->getName();
        $description = $data['description'] ?? $category->getDescription();

        if (
            !is_string($name) ||
            trim($name) === '' ||
            mb_strlen(trim($name)) > 100 ||
            !is_string($description)
        ) {
            http_response_code(422);
            echo json_encode(['error' => 'Invalid category data']);
            exit;
        }

        $name = trim($name);
        $description = trim($description);

        if ($categoryRepository->nameExists($name, $id)) {
            http_response_code(409);
            echo json_encode(['error' => 'Category already exists']);
            exit;
        }

        $categoryRepository->update($id, $name, $description);

        echo json_encode([
            'message' => 'Category updated successfully'
        ]);
        exit;
    }

    // Удаление категории.
    if ($method === 'DELETE') {

        $categoryRepository->delete($id);

        http_response_code(204);
        exit;
    }
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);
