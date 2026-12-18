# My Diary — TaskTracker

**My Diary** is a task management web application developed as part of Laboratory Assignment No. 7 — *Templating and Database Management*.

The project demonstrates server-side web development, relational database management, object-oriented programming, template engines, and web application security fundamentals.

## Technology Stack

- **Backend:** PHP 8.1+
- **Database:** SQLite
- **Database Access:** PDO
- **Dependency Management:** Composer
- **Template Engine:** Twig 3
- **Frontend:** HTML5, CSS3, JavaScript

## Features

- Task creation, editing, deletion, and completion tracking.
- Task categorization and priority management.
- Search functionality and task statistics.
- Interactive dashboard with calendar integration.
- Dual rendering support using native PHP templates and Twig.
- Server-side data validation.
- CSRF protection and XSS prevention.
- Parameterized SQL queries.
- Object-oriented architecture.
- Database migrations.
- Custom Twig filters.
- Automated smoke testing.

## Installation and Setup — Windows

Open PowerShell in the project root directory (`TaskTracker`), where `composer.json` is located.

### 1. Verify the PHP installation

```powershell
php -v
php --ini
php -m
```

Ensure that the following PHP extensions are enabled:

- `PDO`
- `pdo_sqlite`
- `mbstring`

If any extensions are missing, locate the active `php.ini` configuration file using `php --ini` and enable the required extensions.

```ini
extension=pdo_sqlite
extension=mbstring
```

Verify that the `extension_dir` configuration is correct.

SQLite does not require a separate database server installation.

### 2. Install dependencies

```powershell
composer install
```

### 3. Initialize and migrate the database

```powershell
php migrate_db.php
php init_db.php
```

### 4. Start the development server

```powershell
php -S localhost:8000 -t public public/router.php
```

**Important:** Only the `public/` directory should be configured as the document root. The entire project directory must never be publicly accessible.

### 5. Access the application

| Interface | URL |
|---|---|
| Native PHP Templates | [http://localhost:8000/index.php?view=native](http://localhost:8000/index.php?view=native) |
| Twig Templates | [http://localhost:8000/index.php?view=twig](http://localhost:8000/index.php?view=twig) |
| Interactive Dashboard | [http://localhost:8000/dashboard.php](http://localhost:8000/dashboard.php) |

The `vendor/` directory and `composer.lock` file are generated after the first execution of `composer install` and are not included in the original archive.

The native PHP implementation remains functional without Composer or Twig.

After installing dependencies, committing `composer.lock` to the Git repository is recommended to ensure consistent dependency versions.

## Database Architecture

The application uses an existing SQLite database located at `data/mydiary.sqlite3`, preserving the original five sample tasks.

### Database Configuration

| File | Description |
|---|---|
| `config.php` | Database connection settings, DSN, and timezone configuration |
| `schema.sql` | Complete database schema |
| `init_db.php` | Database initialization script |
| `migrate_db.php` | Database migration script |
| `data/mydiary.sqlite3` | SQLite database |
| `data/init.sql` | Legacy database schema created before category support was introduced |

### Creating a Fresh Database

1. Create a backup of `data/mydiary.sqlite3`.
2. Rename the existing database file.
3. Execute the initialization script.

```powershell
php init_db.php
```

Default categories are inserted automatically.

Use `schema.sql` when creating a new database. The legacy `data/init.sql` file is preserved for historical reference.

### Database Relationships

The database implements a **One-to-Many (1:N)** relationship between categories and tasks.

```text
categories                      tasks
┌──────────────────┐            ┌──────────────────┐
│ id (PK)          │            │ id (PK)          │
│                  │ 1 ────── N │ category_id (FK) │
└──────────────────┘            └──────────────────┘
```

- Each task can belong to one category or remain uncategorized.
- Each category can contain multiple tasks.
- Deleting a category automatically sets the associated `category_id` values to `NULL` using `ON DELETE SET NULL`.
- Foreign key enforcement is enabled for every database connection through the `Database` class.

The migration script verifies whether the required column already exists before applying schema changes, preventing duplicate column creation during repeated execution.

## Application Architecture

The project follows object-oriented programming principles with separation of concerns between controllers, models, repositories, business logic, validation, and presentation.

### Project Structure

```text
TaskTracker/
├── public/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── delete.php
│   ├── toggle.php
│   ├── dashboard.php
│   ├── api.php
│   ├── router.php
│   └── static/
├── src/
│   ├── Database.php
│   ├── Task.php
│   ├── Category.php
│   ├── TaskRepository.php
│   ├── CategoryRepository.php
│   ├── TaskValidator.php
│   ├── TaskForm.php
│   ├── TaskService.php
│   ├── View.php
│   └── Csrf.php
├── templates/
│   ├── native/
│   └── twig/
├── data/
│   ├── mydiary.sqlite3
│   └── init.sql
├── tests/
│   └── smoke.php
├── config.php
├── handler.php
├── schema.sql
├── init_db.php
├── migrate_db.php
├── check_db.php
└── composer.json
```

### Controllers

| File | Responsibility |
|---|---|
| `public/index.php` | Task listing and application entry point |
| `public/create.php` | Task creation |
| `public/edit.php` | Task modification |
| `public/delete.php` | Task deletion |
| `public/toggle.php` | Task completion status management |
| `public/dashboard.php` | Interactive dashboard |
| `public/api.php` | API request processing |

### Models and Database Access

| File | Responsibility |
|---|---|
| `src/Database.php` | PDO connection configuration, exception handling, and foreign key enforcement |
| `src/Task.php` | Task domain model |
| `src/Category.php` | Category domain model |
| `src/TaskRepository.php` | Task CRUD operations, search, and statistics |
| `src/CategoryRepository.php` | Category data management |

### Repository Pattern

The repository methods provide object-oriented equivalents of the CRUD functions defined in the original assignment.

| Repository Method | Functional Equivalent |
|---|---|
| `create()` | `createRecord()` |
| `findAll()` | `getAllRecords()` |
| `findById()` | `getRecordById()` |
| `update()` | `updateRecord()` |
| `delete()` | `deleteRecord()` |
| `search()` | `searchRecords()` |

### Business Logic and Validation

| File | Responsibility |
|---|---|
| `src/TaskValidator.php` | Server-side input validation |
| `src/TaskForm.php` | Form data preparation and processing |
| `src/TaskService.php` | Shared business logic for task creation and modification |
| `src/View.php` | Template engine selection and custom Twig filter registration |
| `src/Csrf.php` | CSRF token generation and verification |
| `handler.php` | Shared HTTP request-handling utilities |

### Presentation Layer

The application supports two independent templating implementations.

- `templates/native/` — Native PHP templates.
- `templates/twig/` — Twig templates.

Both implementations provide shared layouts, task forms, task lists, and editing interfaces.

Templates contain no SQL queries or direct access to `$_POST` and `$_GET` superglobals.

The original API and interactive dashboard are preserved through `public/api.php` and `public/static/`.

## Template Engines

### Native PHP Templates

The native PHP implementation uses:

- Reusable templates through `require`.
- Shared form components.
- HTML escaping based on `htmlspecialchars()`.
- Separation of presentation and application logic.

### Twig Templates

The Twig implementation demonstrates:

- Template inheritance using `extends`.
- Reusable content sections using `block`.
- Template inclusion using `include`.
- Iteration using `for`.
- Automatic HTML escaping.
- Custom template filters.

### Custom Twig Filter

The application implements a custom Twig filter called `priority_label`, which converts internal priority codes into human-readable labels.

Example usage:

```twig
{{ task.priority|priority_label }}
```

For a task with the priority value `high`, the output is:

```text
High priority
```

The filter is registered in `View.php` using `TwigFilter` and is available in both task lists and forms.

## Object-Oriented Programming

The application implements several object-oriented design principles.

- Separation of concerns.
- Single-responsibility classes.
- Repository pattern.
- Constructor-based dependency injection.
- Reusable validation logic.
- Separation of business logic and presentation.
- Centralized database access.

Database migration functionality is also included. The custom Twig filter and object-oriented implementation fulfill the selected advanced requirements of the laboratory assignment.

## Security

The application implements multiple security mechanisms.

### Server-Side Validation

Task creation and editing forms are validated on the server.

The demonstration form intentionally omits the HTML `required` attribute and uses `novalidate` to demonstrate independent server-side validation.

Invalid submissions return an HTTP `422` response with descriptive validation errors.

### CSRF Protection

State-changing form submissions are protected using session-based CSRF tokens.

Requests containing missing or invalid tokens are rejected with an HTTP `403 Forbidden` response.

Task deletion requires a POST request. Unsupported HTTP methods return `405 Method Not Allowed`.

### XSS Prevention

User-provided content is escaped before being rendered in HTML.

- Native PHP templates use `htmlspecialchars()`.
- Twig templates use automatic HTML escaping.

### SQL Injection Prevention

Database queries containing user-provided values use PDO prepared statements with `prepare()` and `execute()`.

Database initialization and migration scripts contain static SQL statements.

## HTTP Status Codes

| Status Code | Description | Application Use |
|---|---|---|
| `403` | Forbidden | Missing or invalid CSRF token |
| `405` | Method Not Allowed | Unsupported HTTP request method |
| `422` | Unprocessable Content | Server-side validation failure |

## Manual Testing Scenarios

### 1. Server-Side Validation

- Open the native PHP interface.
- Submit an empty form.
- Verify that the server returns HTTP `422`.
- Confirm that validation errors are displayed.

### 2. Task Creation

- Create a new task.
- Assign a category.
- Verify that the task and its category appear in the task list.

### 3. Task Editing

- Click the **Edit** button.
- Verify that `edit.php?id=X` opens.
- Modify the task fields and save the changes.
- Confirm that the application redirects to the updated task list.

### 4. Twig Rendering

- Switch to the Twig interface.
- Verify that both template engines display the same database records.
- Repeat task creation and editing.
- Verify the functionality of the `priority_label` filter.

### 5. Task Deletion

- Delete a test task using the POST form.
- Verify that the record is removed from both rendering interfaces.

### 6. CSRF Protection

- Open the browser developer tools.
- Remove the hidden `csrf_token` field before submitting the form.
- Verify that the server returns HTTP `403`.
- Send a GET request to `delete.php` and verify that the server returns HTTP `405`.

### 7. XSS Prevention

Create a task with the following title:

```html
<script>alert(1)</script>
```

Verify that the title is displayed as plain text and that the script is not executed.

### 8. Dashboard Functionality

Open the dashboard and verify:

- Calendar functionality.
- Task statistics.
- Task creation through the API.
- Task editing through the API.

## Automated Testing

Run the database verification and smoke tests using the following commands:

```powershell
php check_db.php
php tests/smoke.php
```

The smoke test uses an isolated, temporary, in-memory SQLite database without modifying application data.

### Test Coverage

- CRUD operations.
- Database relationships.
- Input validation.
- Search functionality.
- HTML escaping.
- Template rendering.

Twig-specific tests are automatically skipped if Twig is not installed.

HTTP form handling and CSRF protection should be verified using the manual testing scenarios described above.

---

**My Diary — TaskTracker** demonstrates practical PHP backend development, relational database management, object-oriented architecture, secure form processing, and template-based server-side rendering.