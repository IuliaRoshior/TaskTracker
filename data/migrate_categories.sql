PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT OR IGNORE INTO categories (name, description)
VALUES
    ('General', 'General tasks'),
    ('University', 'University assignments'),
    ('Work', 'Work-related tasks'),
    ('Personal', 'Personal tasks');

ALTER TABLE tasks
ADD COLUMN category_id INTEGER
REFERENCES categories(id)
ON DELETE SET NULL
ON UPDATE CASCADE;

UPDATE tasks
SET category_id = (
    SELECT id FROM categories WHERE name = 'General'
)
WHERE category_id IS NULL;

CREATE INDEX IF NOT EXISTS idx_tasks_category
ON tasks(category_id);
