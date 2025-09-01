<?php

class Task
{
    private PDO $pdo;

    /**
     * Constructor for the Task model.
     * @param PDO $pdo The database connection object.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Fetches all tasks from the database.
     * @return array An array of all tasks.
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    /**
     * Creates a new task.
     * @param string $title The title of the task.
     * @return bool True on success, false on failure.
     */
    public function create(string $title): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO tasks (title) VALUES (?)');
        return $stmt->execute([$title]);
    }

    /**
     * Deletes a task by its ID.
     * @param int $id The ID of the task to delete.
     * @return bool True on success, false on failure.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Toggles the completion status of a task.
     * @param int $id The ID of the task.
     * @param bool $isCompleted The new completion status.
     * @return bool True on success, false on failure.
     */
    public function toggleStatus(int $id, bool $isCompleted): bool
    {
        $stmt = $this->pdo->prepare('UPDATE tasks SET is_completed = ? WHERE id = ?');
        return $stmt->execute([$isCompleted, $id]);
    }
}
